<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'ticket_category_id',
        'category_code',
        'title',
        'short_description',
        'description',
        'priority',
        'status',
        'requester_id',
        'assignee_id',
        'assignment_group_id',      // ⬅️ tambah ini
        'assignment_group',         // (opsional lama, boleh dibiarkan)
        'opened_at',
        'assigned_at',
        'done_at',
        'closed_at',

        'assign_sla_minutes',
        'assign_sla_due_at',
        'assign_sla_status',
        'assign_sla_notified',

        'work_sla_minutes',
        'work_sla_used_minutes',
        'in_progress_started_at',
        'work_sla_status',
        'work_sla_notified',
    ];


    protected $casts = [
        'opened_at'              => 'datetime',
        'assigned_at'            => 'datetime',
        'done_at'                => 'datetime',
        'closed_at'              => 'datetime',
        'assign_sla_due_at'      => 'datetime',
        'in_progress_started_at' => 'datetime',

        'assign_sla_minutes'     => 'integer',
        'work_sla_minutes'       => 'integer',
        'work_sla_used_minutes'  => 'integer',

        'assign_sla_notified'    => 'boolean',
        'work_sla_notified'      => 'boolean',
    ];

    public function assignmentGroup()
    {
        return $this->belongsTo(\App\Models\AssignmentGroup::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Ticket $ticket) {
            $categoryCode = $ticket->category_code ?? 'GEN';
            $companyCode  = 'IFG';
            $datePart     = now()->format('dmy');

            $month = now()->format('m');
            $year  = now()->format('Y');

            $lastTicket = self::where('category_code', $categoryCode)
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', $year)
                ->orderByDesc('id')
                ->first();

            if ($lastTicket) {
                $lastNumber = (int) substr($lastTicket->ticket_number, -5);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }

            $runningNumber = str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

            $ticket->ticket_number = "{$categoryCode}-{$companyCode}-{$datePart}-{$runningNumber}";

            if (! $ticket->opened_at) {
                $ticket->opened_at = now();
            }
        });
    }

    // Relasi
    public function category()
    {
        return $this->belongsTo(TicketCategory::class, 'ticket_category_id');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function statusLogs()
    {
        return $this->hasMany(TicketStatusLog::class)->orderBy('created_at');
    }

    public function tickets()
    {
        // dipakai di TicketCategory, tapi aman kalau tetap ada
        return $this->hasMany(self::class, 'ticket_category_id');
    }

    /**
     * Tambahkan durasi kerja (menit) dari in_progress_started_at sampai sekarang.
     * Dipakai saat mark DONE.
     */
    public function addWorkTimeUntilNow(): void
    {
        if ($this->in_progress_started_at) {
            $minutes = $this->in_progress_started_at->diffInMinutes(now());
            $this->work_sla_used_minutes += $minutes;
            $this->in_progress_started_at = null;
        }
    }

    /**
     * Catat perubahan status ke table logs.
     */
    public function addStatusLog(?string $from, string $to, int $userId, ?string $note = null): void
    {
        $this->statusLogs()->create([
            'from_status' => $from,
            'to_status'   => $to,
            'user_id'     => $userId,
            'note'        => $note,
        ]);
    }
}
