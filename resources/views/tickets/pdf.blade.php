<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Tickets SLA Report</title>
    <style>
        * {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            box-sizing: border-box;
        }

        body {
            margin: 20px;
            color: #111827;
        }

        h1 {
            font-size: 18px;
            margin: 0 0 4px 0;
            color: #111827;
        }

        h2 {
            font-size: 11px;
            margin: 0;
            color: #374151;
        }

        .subtitle {
            font-size: 9px;
            color: #6b7280;
        }

        .header {
            width: 100%;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            padding: 0;
            vertical-align: top;
        }

        .brand {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #4b5563;
            font-weight: bold;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 999px;
            font-size: 8px;
            font-weight: bold;
            color: #ffffff;
            line-height: 1.4;
            margin-right: 4px;
            margin-bottom: 3px;
        }

        .badge-priority-low {
            background: #10b981;
        }

        .badge-priority-medium {
            background: #facc15;
            color: #1f2933;
        }

        .badge-priority-high {
            background: #f97316;
        }

        .badge-priority-critical {
            background: #ef4444;
        }

        .badge-status-open {
            background: #3b82f6;
        }

        .badge-status-in_progress {
            background: #6366f1;
        }

        .badge-status-pending {
            background: #eab308;
            color: #1f2933;
        }

        .badge-status-done {
            background: #22c55e;
        }

        .badge-status-closed {
            background: #6b7280;
        }

        .badge-sla-ok {
            background: #16a34a;
        }

        .badge-sla-breach {
            background: #dc2626;
        }

        .badge-sla-on_time {
            background: #0ea5e9;
        }

        .summary-grid {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 4px;
            margin-bottom: 10px;
        }

        .summary-grid td {
            padding: 0;
            font-size: 9px;
            vertical-align: top;
        }

        .summary-box {
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background: #f9fafb;
            padding: 6px 8px;
        }

        .summary-title {
            font-weight: bold;
            color: #4b5563;
            margin-bottom: 2px;
        }

        .summary-value {
            font-size: 12px;
            font-weight: bold;
            color: #111827;
        }

        table.tickets {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        table.tickets th,
        table.tickets td {
            border: 1px solid #d1d5db;
            padding: 4px 5px;
        }

        table.tickets th {
            background: #4f46e5;
            color: #ffffff;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        table.tickets tr:nth-child(even) {
            background: #f9fafb;
        }

        table.tickets tr:nth-child(odd) {
            background: #ffffff;
        }

        table.tickets tr.highlight-critical {
            background: #fef2f2;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .small {
            font-size: 9px;
        }

        .mt-2 {
            margin-top: 6px;
        }

        .muted {
            color: #6b7280;
        }
    </style>
</head>

<body>
    {{-- HEADER --}}
    <div class="header">
        <table class="header-table">
            <tr>
                <td width="60%">
                    <div class="brand">Platform DayOps – Ticketing SLA</div>
                    <h1>Tickets SLA Report</h1>
                    <div class="subtitle">
                        @php
                            $hasPeriod = !empty($startDate) || !empty($endDate);
                        @endphp

                        Periode:
                        @if ($hasPeriod)
                            <strong>
                                {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'Awal' }}
                                &ndash;
                                {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : 'Sekarang' }}
                            </strong>
                        @else
                            <strong>Seluruh ticket</strong>
                        @endif
                        <br>
                        Filter SLA:
                        <strong>{{ $slaFilter ? strtoupper(str_replace('_', ' ', $slaFilter)) : 'Tidak ada' }}</strong>
                        <br>
                        Generated at: {{ $generatedAt->format('d M Y H:i') }}<br>
                        Generated by: {{ $user->name }} ({{ $user->email }})
                    </div>
                </td>
                <td width="40%" class="text-right">
                    <h2>IFG × Arthatech</h2>
                    <div class="subtitle">
                        Internal Monitoring &amp; Support<br>
                        Platform DayOps Ticketing SLA
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- PREP DATA RINGKASAN --}}
    @php
        $total = $tickets->count();
        $byStatus = $tickets->groupBy('status');
        $byPriority = $tickets->groupBy('priority');
    @endphp

    {{-- SUMMARY GRID --}}
    <table class="summary-grid">
        <tr>
            {{-- KOTAK 1: RINGKASAN TICKET --}}
            <td width="50%">
                <table class="summary-box" width="100%">
                    <tr>
                        <td>
                            <div class="summary-title">Ringkasan Ticket</div>
                            <div class="summary-value">{{ $total }} Ticket</div>
                            <div class="subtitle" style="margin-top:2px;">
                                Status:
                                @forelse ($byStatus as $status => $group)
                                    <span class="badge badge-status-{{ $status }}">
                                        {{ strtoupper(str_replace('_', ' ', $status)) }}: {{ $group->count() }}
                                    </span>
                                    &nbsp;
                                @empty
                                    <span class="muted">Tidak ada data status.</span>
                                @endforelse
                            </div>
                            <div class="subtitle" style="margin-top:2px;">
                                Prioritas:
                                @forelse ($byPriority as $prio => $group)
                                    @php $class = 'badge-priority-'.$prio; @endphp
                                    <span class="badge {{ $class }}">
                                        {{ strtoupper($prio) }}: {{ $group->count() }}
                                    </span>
                                    &nbsp;
                                @empty
                                    <span class="muted">Tidak ada data prioritas.</span>
                                @endforelse
                            </div>
                        </td>
                    </tr>
                </table>
            </td>

            {{-- KOTAK 2: RINGKASAN SLA --}}
            <td width="50%">
                <table class="summary-box" width="100%">
                    <tr>
                        <td>
                            <div class="summary-title">Ringkasan SLA</div>
                            <table style="width:100%; border-collapse:collapse; margin-top:2px;">
                                <tr>
                                    <td class="small" width="50%">
                                        <strong>Assign SLA</strong><br>
                                        <div style="margin-top:5px;">
                                            <span class="badge badge-sla-on_time">
                                                ON_TIME: {{ $assignCounts['on_time'] }}
                                            </span>
                                            <span class="badge badge-sla-ok">
                                                MET: {{ $assignCounts['met'] }}
                                            </span>
                                            <span class="badge badge-sla-breach">
                                                BREACH: {{ $assignCounts['breach'] }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="small" width="50%">
                                        <strong>Work SLA</strong><br>
                                        <div style="margin-top:5px;">
                                            <span class="badge badge-sla-on_time">
                                                ON_TIME: {{ $assignCounts['on_time'] }}
                                            </span>
                                            <span class="badge badge-sla-ok">
                                                MET: {{ $assignCounts['met'] }}
                                            </span>
                                            <span class="badge badge-sla-breach">
                                                BREACH: {{ $assignCounts['breach'] }}
                                            </span>
                                        </div>

                                    </td>
                                </tr>
                            </table>
                            <div class="subtitle" style="margin-top:4px;">
                                Catatan: MET = selesai sesuai target SLA, BREACH = melewati target SLA.
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- TABEL DETAIL --}}
    <table class="tickets">
        <thead>
            <tr>
                <th>No</th>
                <th>Ticket Number</th>
                <th>Title / Short Description</th>
                <th>Category</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Assign SLA</th>
                <th>Work SLA</th>
                <th>Opened</th>
                <th>Requester</th>
                <th>Assignee</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $i => $ticket)
                @php
                    $rowClass = $ticket->priority === 'critical' ? 'highlight-critical' : '';
                    $prioClass = 'badge-priority-' . $ticket->priority;
                    $statusClass = 'badge-status-' . $ticket->status;
                    $assignClass =
                        $ticket->assign_sla_status === 'breach'
                            ? 'badge-sla-breach'
                            : ($ticket->assign_sla_status === 'met'
                                ? 'badge-sla-ok'
                                : 'badge-sla-on_time');
                    $workClass =
                        $ticket->work_sla_status === 'breach'
                            ? 'badge-sla-breach'
                            : ($ticket->work_sla_status === 'met'
                                ? 'badge-sla-ok'
                                : 'badge-sla-on_time');
                @endphp
                <tr class="{{ $rowClass }}">
                    <td class="text-center small">{{ $i + 1 }}</td>
                    <td class="small">{{ $ticket->ticket_number }}</td>
                    <td class="small">
                        <strong>{{ $ticket->title }}</strong><br>
                        <span class="subtitle">{{ $ticket->short_description }}</span>
                    </td>
                    <td class="small">{{ $ticket->category?->name ?? '-' }}</td>
                    <td class="small">
                        <span class="badge {{ $prioClass }}">
                            {{ strtoupper($ticket->priority) }}
                        </span>
                    </td>
                    <td class="small">
                        <span class="badge {{ $statusClass }}">
                            {{ strtoupper(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                    </td>
                    <td class="small">
                        <span class="badge {{ $assignClass }}">
                            {{ strtoupper($ticket->assign_sla_status ?? '-') }}
                        </span>
                    </td>
                    <td class="small">
                        <span class="badge {{ $workClass }}">
                            {{ strtoupper($ticket->work_sla_status ?? '-') }}
                        </span>
                    </td>
                    <td class="small">
                        {{ optional($ticket->opened_at)->format('d M Y H:i') ?? '-' }}
                    </td>
                    <td class="small">{{ $ticket->requester?->name ?? '-' }}</td>
                    <td class="small">{{ $ticket->assignee?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center small">
                        Tidak ada data ticket.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-2 subtitle">
        * Baris berwarna merah muda menandakan ticket dengan prioritas CRITICAL.
    </div>
</body>

</html>
