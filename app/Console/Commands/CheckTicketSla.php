<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use App\Services\FonnteService;
use Illuminate\Console\Command;

class CheckTicketSla extends Command
{
    protected $signature = 'ticket:sla-check';
    protected $description = 'Cek SLA assign & work untuk ticket, update status dan kirim notifikasi WA jika breach';

    public function handle(): int
    {
        $this->info('Checking ticket SLA...');

        $this->checkAssignSla();
        $this->checkWorkSla();

        $this->info('Done.');
        return Command::SUCCESS;
    }

    protected function checkAssignSla(): void
    {
        $service = app(FonnteService::class);

        $tickets = Ticket::where('status', 'open')
            ->where('assign_sla_status', 'on_time')
            ->where('assign_sla_notified', false)
            ->whereNotNull('assign_sla_due_at')
            ->where('assign_sla_due_at', '<', now())
            ->get();

        if ($tickets->isEmpty()) {
            $this->line('No assign SLA breach.');
            return;
        }

        foreach ($tickets as $ticket) {
            $ticket->assign_sla_status   = 'breach';
            $ticket->assign_sla_notified = true;
            $ticket->save();

            if ($service->isEnabled()) {
                $message = $this->buildAssignBreachMessage($ticket);
                $service->send(null, $message); // null => default target (misal grup NOC)
            }

            $this->line("Assign SLA breach: {$ticket->ticket_number}");
        }
    }

    protected function checkWorkSla(): void
    {
        $service = app(FonnteService::class);

        $tickets = Ticket::whereIn('status', ['in_progress', 'pending'])
            ->where('work_sla_status', 'on_time')
            ->where('work_sla_notified', false)
            ->get();

        if ($tickets->isEmpty()) {
            $this->line('No work SLA breach.');
            return;
        }

        foreach ($tickets as $ticket) {
            // hitung total menit terpakai sampai sekarang
            $used = $ticket->work_sla_used_minutes ?? 0;

            if ($ticket->status === 'in_progress' && $ticket->in_progress_started_at) {
                $used += $ticket->in_progress_started_at->diffInMinutes(now());
            }

            if ($ticket->work_sla_minutes !== null && $used > $ticket->work_sla_minutes) {
                $ticket->work_sla_status   = 'breach';
                $ticket->work_sla_notified = true;
                $ticket->save();

                if ($service->isEnabled()) {
                    $message = $this->buildWorkBreachMessage($ticket, $used);
                    $service->send(null, $message); // kirim ke default target
                }

                $this->line("Work SLA breach: {$ticket->ticket_number}");
            }
        }
    }

    protected function buildAssignBreachMessage(Ticket $ticket): string
    {
        $prefix = config('fonnte.prefix', '[PlatformDayops]');
        $statusLabel   = strtoupper(str_replace('_', ' ', $ticket->status));
        $priorityLabel = strtoupper($ticket->priority);

        return "{$prefix}\n"
            . "ALERT: ASSIGN SLA BREACH\n"
            . "Ticket : {$ticket->ticket_number}\n"
            . "Title  : {$ticket->title}\n"
            . "Kategori : {$ticket->category?->name}\n"
            . "Prioritas: {$priorityLabel}\n"
            . "Status   : {$statusLabel}\n"
            . "Requester: {$ticket->requester?->name}\n"
            . "Opened   : " . optional($ticket->opened_at)->format('d M Y H:i') . "\n"
            . "Target assign: {$ticket->assign_sla_minutes} menit\n"
            . "Condition: Ticket masih OPEN dan sudah melewati batas assign.\n";
    }

    protected function buildWorkBreachMessage(Ticket $ticket, int $usedMinutes): string
    {
        $prefix = config('fonnte.prefix', '[PlatformDayops]');
        $statusLabel   = strtoupper(str_replace('_', ' ', $ticket->status));
        $priorityLabel = strtoupper($ticket->priority);

        return "{$prefix}\n"
            . "ALERT: WORK SLA BREACH\n"
            . "Ticket : {$ticket->ticket_number}\n"
            . "Title  : {$ticket->title}\n"
            . "Kategori : {$ticket->category?->name}\n"
            . "Prioritas: {$priorityLabel}\n"
            . "Status   : {$statusLabel}\n"
            . "Requester: {$ticket->requester?->name}\n"
            . "Opened   : " . optional($ticket->opened_at)->format('d M Y H:i') . "\n"
            . "Target kerja: {$ticket->work_sla_minutes} menit\n"
            . "Terpakai    : {$usedMinutes} menit (estimasi)\n"
            . "Condition: SLA penyelesaian sudah terlewati, mohon perhatian.\n";
    }
}
