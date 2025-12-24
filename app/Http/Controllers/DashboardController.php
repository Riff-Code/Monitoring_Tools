<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketCategory;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // ------ Query dasar ticket ------
        $ticketQuery = Ticket::query();

        // Requester hanya lihat tiket miliknya sendiri
        if ($user->isRequester()) {
            $ticketQuery->where('requester_id', $user->id);
        }

        // Ambil semua tiket (sesuai role)
        $tickets = $ticketQuery->get();

        // ------ Statistik utama ------
        $totalTickets = $tickets->count();
        $openTickets  = $tickets->where('status', 'open')->count();
        $inProgress   = $tickets->where('status', 'in_progress')->count();
        $pending      = $tickets->where('status', 'pending')->count();
        $done         = $tickets->where('status', 'done')->count();
        $closed       = $tickets->where('status', 'closed')->count();

        // ------ By kategori (pakai relasi, tetap filtered per requester kalau perlu) ------
        $byCategory = TicketCategory::query()
            ->withCount(['tickets' => function ($q) use ($user) {
                if ($user->isRequester()) {
                    $q->where('requester_id', $user->id);
                }
            }])
            ->orderBy('code')
            ->get();

        // ------ By status & priority (dari collection tiket yang sudah difilter) ------
        $statusCounts = $tickets
            ->groupBy('status')
            ->map->count()
            ->toArray();

        $priorityCounts = $tickets
            ->groupBy('priority')
            ->map->count()
            ->toArray();

        // ------ 5 tiket terakhir khusus requester ------
        $latestMyTickets = null;
        if ($user->isRequester()) {
            $latestMyTickets = Ticket::with('category')
                ->where('requester_id', $user->id)
                ->orderByDesc('opened_at')
                ->limit(5)
                ->get();
        }

        return view('dashboard', [
            'totalTickets'   => $totalTickets,
            'openTickets'    => $openTickets,
            'inProgress'     => $inProgress,
            'pending'        => $pending,
            'done'           => $done,
            'closed'         => $closed,
            'byCategory'     => $byCategory,
            'statusCounts'   => $statusCounts,
            'priorityCounts' => $priorityCounts,
            'latestMyTickets' => $latestMyTickets,
        ]);
    }
}
