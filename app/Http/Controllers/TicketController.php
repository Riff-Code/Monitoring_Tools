<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use App\Models\AssignmentGroup;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\FonnteService;

class TicketController extends Controller
{
    /**
     * List ticket + filter tanggal + filter SLA.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Ticket::with(['category', 'requester', 'assignee', 'assignmentGroup']);

        // Jika requester, hanya boleh lihat ticket miliknya
        if ($user->isRequester()) {
            $query->where('requester_id', $user->id);
        }

        // Filter tanggal (berdasarkan opened_at)
        if ($request->filled('start_date')) {
            $query->whereDate('opened_at', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('opened_at', '<=', $request->input('end_date'));
        }

        // Filter SLA
        $slaFilter = $request->input('sla_filter');
        $this->applySlaFilter($query, $slaFilter);

        // Urutkan terbaru di atas
        $tickets = $query
            ->orderByDesc('opened_at')
            ->paginate(10)
            ->withQueryString();

        return view('tickets.index', compact('tickets', 'slaFilter'));
    }

    /**
     * Terapkan filter SLA ke query ticket (digunakan di index & exportPdf).
     */
    protected function applySlaFilter($query, ?string $filter): void
    {
        if (!$filter) {
            return;
        }

        switch ($filter) {
            case 'assign_breach':
                $query->where('assign_sla_status', 'breach');
                break;

            case 'work_breach':
                $query->where('work_sla_status', 'breach');
                break;

            case 'any_breach':
                $query->where(function ($q) {
                    $q->where('assign_sla_status', 'breach')
                        ->orWhere('work_sla_status', 'breach');
                });
                break;

            case 'sla_ok':
                $query->whereIn('assign_sla_status', ['on_time', 'met'])
                    ->whereIn('work_sla_status', ['on_time', 'met']);
                break;
        }
    }

    /**
     * Form create ticket.
     */
    public function create()
    {
        $user = auth()->user();

        $categories = TicketCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        $assignmentGroups = AssignmentGroup::where('is_active', true)
            ->orderBy('name')
            ->get();

        $priorities = ['low', 'medium', 'high', 'critical'];

        return view('tickets.create', compact(
            'categories',
            'priorities',
            'assignmentGroups',
            'user'
        ));
    }

    /**
     * Simpan ticket baru.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'ticket_category_id'   => 'required|exists:ticket_categories,id',
            'title'                => 'required|string|max:255',
            'short_description'    => 'required|string|max:255',
            'description'          => 'nullable|string',
            'priority'             => 'required|in:low,medium,high,critical',
            'assignment_group_id'  => 'nullable|exists:assignment_groups,id',
        ]);

        $category = TicketCategory::findOrFail($validated['ticket_category_id']);

        // SLA assign (menit)
        $assignSlaMinutes = match ($validated['priority']) {
            'low', 'medium' => 15,
            'high'          => 10,
            'critical'      => 5,
            default         => 15,
        };

        // SLA work (menit)
        $workSlaMinutes = match ($validated['priority']) {
            'low'       => 48 * 60,
            'medium'    => 24 * 60,
            'high'      => 16 * 60,
            'critical'  => 8 * 60,
            default     => 24 * 60,
        };

        $ticket = Ticket::create([
            'ticket_category_id'    => $category->id,
            'category_code'         => $category->code,
            'title'                 => $validated['title'],
            'short_description'     => $validated['short_description'],
            'description'           => $validated['description'] ?? null,
            'priority'              => $validated['priority'],
            'status'                => 'open',
            'requester_id'          => $user->id,
            'assignment_group_id'   => $validated['assignment_group_id'] ?? null,
            'assignee_id'           => null,
            'assignment_group'      => null,
            'opened_at'             => now(),

            'assign_sla_minutes'    => $assignSlaMinutes,
            'assign_sla_due_at'     => now()->addMinutes($assignSlaMinutes),
            'assign_sla_status'     => 'on_time',

            'work_sla_minutes'      => $workSlaMinutes,
            'work_sla_used_minutes' => 0,
            'work_sla_status'       => 'on_time',
        ]);

        // Log status awal
        $ticket->addStatusLog(null, 'open', $user->id, 'Ticket created');

        // WA notifikasi
        $this->notifyViaWhatsApp($ticket, 'TICKET CREATED');

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Ticket berhasil dibuat dengan nomor: ' . $ticket->ticket_number);
    }

    /**
     * Detail ticket.
     */
    public function show(Ticket $ticket)
    {
        $ticket->load(['category', 'requester', 'assignee', 'statusLogs.user', 'assignmentGroup']);

        $user = auth()->user();

        if ($user->isRequester() && $ticket->requester_id !== $user->id) {
            abort(403);
        }

        // Engineer untuk dropdown assign:
        if ($ticket->assignmentGroup) {
            // hanya member group ini
            $engineers = $ticket->assignmentGroup
                ->users()
                ->where('role', 'engineer')
                ->orderBy('name')
                ->get();
        } else {
            // fallback: semua engineer
            $engineers = User::where('role', 'engineer')
                ->orderBy('name')
                ->get();
        }

        return view('tickets.show', compact('ticket', 'engineers'));
    }

    /**
     * Export daftar ticket ke PDF (mengikuti filter index).
     */
    public function exportPdf(Request $request)
    {
        $user = auth()->user();

        $query = Ticket::with(['category', 'requester', 'assignee', 'assignmentGroup']);

        if ($user->isRequester()) {
            $query->where('requester_id', $user->id);
        }

        // Filter tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('opened_at', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('opened_at', '<=', $request->input('end_date'));
        }

        // Filter SLA
        $slaFilter = $request->input('sla_filter');
        $this->applySlaFilter($query, $slaFilter);

        $tickets = $query->orderBy('opened_at')->get();

        // Ringkasan SLA
        $assignCounts = [
            'on_time' => $tickets->where('assign_sla_status', 'on_time')->count(),
            'met'     => $tickets->where('assign_sla_status', 'met')->count(),
            'breach'  => $tickets->where('assign_sla_status', 'breach')->count(),
        ];

        $workCounts = [
            'on_time' => $tickets->where('work_sla_status', 'on_time')->count(),
            'met'     => $tickets->where('work_sla_status', 'met')->count(),
            'breach'  => $tickets->where('work_sla_status', 'breach')->count(),
        ];

        $pdf = Pdf::loadView('tickets.pdf', [
            'tickets'      => $tickets,
            'generatedAt'  => now(),
            'user'         => $user,
            'assignCounts' => $assignCounts,
            'workCounts'   => $workCounts,
            'slaFilter'    => $slaFilter,
            'startDate'    => $request->input('start_date'),
            'endDate'      => $request->input('end_date'),
        ])->setPaper('a4', 'portrait');

        $filename = 'tickets-' . now()->format('Ymd-His') . '.pdf';

        return $pdf->download($filename);
    }

    // ===== STATUS & SLA =====

    public function startProgress(Request $request, Ticket $ticket)
    {
        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isEngineer()) {
            abort(403, 'Hanya admin/engineer yang boleh mengubah status.');
        }

        if ($ticket->status !== 'open') {
            return back()->with('error', 'Ticket tidak dalam status Open.');
        }

        $validated = $request->validate([
            'assignee_id' => 'required|exists:users,id',
        ]);

        $fromStatus = $ticket->status;

        $ticket->assignee_id            = $validated['assignee_id'];
        $ticket->status                 = 'in_progress';
        $ticket->assigned_at            = now();
        $ticket->in_progress_started_at = now();

        // Hitung SLA assign
        if ($ticket->assign_sla_due_at && $ticket->assigned_at) {
            if ($ticket->assigned_at->lessThanOrEqualTo($ticket->assign_sla_due_at)) {
                $ticket->assign_sla_status = 'met';
            } else {
                $ticket->assign_sla_status = 'breach';
            }
        }

        $ticket->save();

        $ticket->addStatusLog($fromStatus, 'in_progress', $user->id, 'Assigned to engineer');

        // 🔔 WA: kirim ke assignee + requester (kalau mau)
        $targets = [];

        if ($ticket->assignee && ($ticket->assignee->phone ?? false)) {
            $targets[] = $ticket->assignee->phone;
        }
        if ($ticket->requester && ($ticket->requester->phone ?? false)) {
            $targets[] = $ticket->requester->phone;
        }

        $targetString = implode(',', $targets) ?: null;

        $this->notifyViaWhatsApp($ticket, 'TICKET ASSIGNED', $targetString);

        return back()->with('success', 'Ticket telah di-assign dan status menjadi In Progress.');
    }

    public function setPending(Ticket $ticket)
    {
        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isEngineer()) {
            abort(403, 'Hanya admin/engineer yang boleh mengubah status.');
        }

        if ($ticket->status !== 'in_progress') {
            return back()->with('error', 'Ticket tidak dalam status In Progress.');
        }

        $fromStatus = $ticket->status;

        // hitung waktu kerja sampai sekarang, lalu pause
        $ticket->addWorkTimeUntilNow();
        $ticket->status = 'pending';
        $ticket->save();

        $ticket->addStatusLog($fromStatus, 'pending', $user->id, 'Ticket set to pending');

        return back()->with('success', 'Ticket di-set Pending. SLA kerja pause.');
    }

    public function resumeFromPending(Ticket $ticket)
    {
        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isEngineer()) {
            abort(403, 'Hanya admin/engineer yang boleh mengubah status.');
        }

        if ($ticket->status !== 'pending') {
            return back()->with('error', 'Ticket tidak dalam status Pending.');
        }

        $fromStatus = $ticket->status;

        $ticket->status                 = 'in_progress';
        $ticket->in_progress_started_at = now();
        $ticket->save();

        $ticket->addStatusLog($fromStatus, 'in_progress', $user->id, 'Resume from pending');

        return back()->with('success', 'Ticket dilanjutkan kembali (In Progress).');
    }

    public function markDone(Ticket $ticket)
    {
        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isEngineer()) {
            abort(403, 'Hanya admin/engineer yang boleh mengubah status.');
        }

        if ($ticket->status !== 'in_progress') {
            return back()->with('error', 'Ticket tidak dalam status In Progress.');
        }

        $fromStatus = $ticket->status;

        $ticket->addWorkTimeUntilNow();
        $ticket->status  = 'done';
        $ticket->done_at = now();

        // Hitung SLA work
        if ($ticket->work_sla_minutes !== null) {
            if ($ticket->work_sla_used_minutes <= $ticket->work_sla_minutes) {
                $ticket->work_sla_status = 'met';
            } else {
                $ticket->work_sla_status = 'breach';
            }
        }

        $ticket->save();

        $ticket->addStatusLog($fromStatus, 'done', $user->id, 'Ticket marked as done');

        // 🔔 WA: kirim ke requester
        $target = null;
        if ($ticket->requester && ($ticket->requester->phone ?? false)) {
            $target = $ticket->requester->phone;
        }

        $this->notifyViaWhatsApp($ticket, 'TICKET DONE', $target);

        return back()->with('success', 'Ticket selesai (Done).');
    }

    public function closeTicket(Ticket $ticket)
    {
        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isEngineer()) {
            abort(403, 'Hanya admin/engineer yang boleh mengubah status.');
        }

        if ($ticket->status !== 'done') {
            return back()->with('error', 'Ticket tidak dalam status Done.');
        }

        $fromStatus = $ticket->status;

        $ticket->status    = 'closed';
        $ticket->closed_at = now();
        $ticket->save();

        $ticket->addStatusLog($fromStatus, 'closed', $user->id, 'Ticket closed');

        // 🔔 WA: broadcast ke group saja (target null → pakai default di service kalau ada)
        $this->notifyViaWhatsApp($ticket, 'TICKET CLOSED');

        return back()->with('success', 'Ticket telah di-close.');
    }

    public function destroy(Ticket $ticket)
    {
        $user = auth()->user();

        // Hanya Admin yang boleh menghapus ticket
        if (! $user->isAdmin()) {
            abort(403, 'Hanya Admin yang boleh menghapus ticket.');
        }

        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Ticket berhasil dihapus.');
    }


    /**
     * Kirim notifikasi WA via Fonnte dengan template singkat.
     */
    private function notifyViaWhatsApp(Ticket $ticket, string $event, ?string $target = null): void
    {
        /** @var FonnteService $service */
        $service = app(FonnteService::class);

        if (!$service->isEnabled()) {
            return;
        }

        $prefix = config('fonnte.prefix', '[Ticketing SLA]');

        $statusLabel   = strtoupper(str_replace('_', ' ', $ticket->status));
        $priorityLabel = strtoupper($ticket->priority);

        $baseMessage = "{$prefix}\n"
            . "Event    : {$event}\n"
            . "Ticket   : {$ticket->ticket_number}\n"
            . "Title    : {$ticket->title}\n"
            . "Kategori : {$ticket->category?->name}\n"
            . "Prioritas: {$priorityLabel}\n"
            . "Status   : {$statusLabel}\n"
            . "Requester: {$ticket->requester?->name}\n"
            . "Assignee : " . ($ticket->assignee?->name ?? '-') . "\n"
            . "Opened   : " . optional($ticket->opened_at)->format('d M Y H:i');

        // Tambahan khusus tergantung event
        switch ($event) {
            case 'TICKET CREATED':
                $extra = "\n\nTicket baru telah dibuat. Mohon diproses sesuai SLA.";
                break;
            case 'TICKET ASSIGNED':
                $extra = "\n\nTicket telah di-assign dan status menjadi IN PROGRESS.";
                break;
            case 'TICKET DONE':
                $extra = "\n\nTicket sudah dikerjakan dan berstatus DONE. Silakan verifikasi hasil.";
                break;
            case 'TICKET CLOSED':
                $extra = "\n\nTicket telah CLOSED.";
                break;
            default:
                $extra = '';
                break;
        }

        $service->send($target, $baseMessage . $extra);
    }
}
