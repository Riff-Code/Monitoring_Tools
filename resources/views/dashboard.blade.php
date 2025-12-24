@php
    use Illuminate\Support\Facades\Auth;

    $user = Auth::user();
    $isRequester = $user->isRequester();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $isRequester ? 'My Ticket Dashboard' : 'Ticketing SLA Dashboard' }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    {{ $isRequester
                        ? 'Ringkasan tiket yang kamu ajukan di sistem Ticketing SLA.'
                        : 'Ringkasan global tiket operasional dan status SLA.' }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6 bg-slate-50/70">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- RINGKASAN ANGKA --}}
            <div class="grid lg:grid-cols-5 md:grid-cols-3 grid-cols-2 gap-4">

                {{-- Total --}}
                <div class="bg-white shadow-sm rounded-xl px-4 py-3 border border-slate-100">
                    <p class="text-[11px] text-gray-500 mb-1">
                        {{ $isRequester ? 'Total My Tickets' : 'Total Tickets' }}
                    </p>
                    <p class="text-2xl font-bold text-slate-900 leading-none">
                        {{ $totalTickets }}
                    </p>
                    <p class="text-[11px] text-gray-400 mt-1">
                        Semua status
                    </p>
                </div>

                {{-- Open --}}
                <div class="bg-white shadow-sm rounded-xl px-4 py-3 border border-blue-100">
                    <p class="text-[11px] text-blue-700 mb-1 font-semibold">Open</p>
                    <p class="text-2xl font-bold text-blue-700 leading-none">
                        {{ $openTickets }}
                    </p>
                    <p class="text-[11px] text-gray-400 mt-1">
                        Ticket baru menunggu assign
                    </p>
                </div>

                {{-- In Progress --}}
                <div class="bg-white shadow-sm rounded-xl px-4 py-3 border border-indigo-100">
                    <p class="text-[11px] text-indigo-700 mb-1 font-semibold">In Progress</p>
                    <p class="text-2xl font-bold text-indigo-700 leading-none">
                        {{ $inProgress }}
                    </p>
                    <p class="text-[11px] text-gray-400 mt-1">
                        Sedang dikerjakan engineer
                    </p>
                </div>

                {{-- Pending --}}
                <div class="bg-white shadow-sm rounded-xl px-4 py-3 border border-amber-100">
                    <p class="text-[11px] text-amber-700 mb-1 font-semibold">Pending</p>
                    <p class="text-2xl font-bold text-amber-700 leading-none">
                        {{ $pending }}
                    </p>
                    <p class="text-[11px] text-gray-400 mt-1">
                        Ditunda / menunggu follow up
                    </p>
                </div>

                {{-- Closed --}}
                <div class="bg-white shadow-sm rounded-xl px-4 py-3 border border-emerald-100">
                    <p class="text-[11px] text-emerald-700 mb-1 font-semibold">Closed</p>
                    <p class="text-2xl font-bold text-emerald-700 leading-none">
                        {{ $closed }}
                    </p>
                    <p class="text-[11px] text-gray-400 mt-1">
                        Selesai & ticket ditutup
                    </p>
                </div>
            </div>

            {{-- CHARTS / RECENT TICKETS --}}
            @if (!$isRequester)
                {{-- ADMIN & ENGINEER: fokus ke statistik --}}
                <div class="grid md:grid-cols-3 gap-4">
                    <div class="bg-white shadow-sm rounded-xl p-4 border border-slate-100">
                        <h3 class="text-sm font-semibold mb-2 text-slate-800">Tickets by Category</h3>
                        <canvas id="chartCategory" height="180"></canvas>
                    </div>
                    <div class="bg-white shadow-sm rounded-xl p-4 border border-slate-100">
                        <h3 class="text-sm font-semibold mb-2 text-slate-800">Tickets by Status</h3>
                        <canvas id="chartStatus" height="180"></canvas>
                    </div>
                    <div class="bg-white shadow-sm rounded-xl p-4 border border-slate-100">
                        <h3 class="text-sm font-semibold mb-2 text-slate-800">Tickets by Priority</h3>
                        <canvas id="chartPriority" height="180"></canvas>
                    </div>
                </div>
            @else
                {{-- REQUESTER: list tiket terbaru milik dia --}}
                <div class="bg-white shadow-sm rounded-xl p-4 border border-slate-100">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800">
                                My Latest Tickets
                            </h3>
                            <p class="text-[11px] text-gray-500">
                                5 tiket terakhir yang kamu ajukan.
                            </p>
                        </div>
                        <a href="{{ route('tickets.index') }}"
                            class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold">
                            Lihat semua tiket →
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-xs">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-left font-semibold">
                                    <th class="px-3 py-2">Ticket</th>
                                    <th class="px-3 py-2">Kategori</th>
                                    <th class="px-3 py-2">Prioritas</th>
                                    <th class="px-3 py-2">Status</th>
                                    <th class="px-3 py-2">Opened</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestMyTickets ?? [] as $ticket)
                                    <tr class="border-t border-slate-100 hover:bg-slate-50">
                                        <td class="px-3 py-2">
                                            <div class="font-semibold text-slate-800">
                                                {{ $ticket->title }}
                                            </div>
                                            <div class="text-[11px] text-slate-500 font-mono">
                                                {{ $ticket->ticket_number }}
                                            </div>
                                        </td>
                                        <td class="px-3 py-2 text-[11px] text-slate-700">
                                            {{ $ticket->category?->name ?? '-' }}
                                        </td>
                                        <td class="px-3 py-2">
                                            @php
                                                $prioColor = match ($ticket->priority) {
                                                    'critical' => 'bg-red-100 text-red-700',
                                                    'high' => 'bg-orange-100 text-orange-700',
                                                    'medium' => 'bg-yellow-100 text-yellow-700',
                                                    'low' => 'bg-green-100 text-green-700',
                                                    default => 'bg-gray-100 text-gray-700',
                                                };
                                            @endphp
                                            <span
                                                class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $prioColor }}">
                                                {{ strtoupper($ticket->priority) }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2">
                                            @php
                                                $status = $ticket->status;
                                                $statusColor = match ($status) {
                                                    'open' => 'bg-blue-100 text-blue-700',
                                                    'in_progress' => 'bg-indigo-100 text-indigo-700',
                                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                                    'done' => 'bg-emerald-100 text-emerald-700',
                                                    'closed' => 'bg-gray-200 text-gray-700',
                                                    default => 'bg-gray-100 text-gray-700',
                                                };
                                            @endphp
                                            <span
                                                class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $statusColor }}">
                                                {{ strtoupper(str_replace('_', ' ', $status)) }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2 text-[11px] text-slate-600">
                                            {{ optional($ticket->opened_at)->format('d M Y H:i') ?? '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-3 py-4 text-center text-[11px] text-slate-500">
                                            Kamu belum membuat ticket.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Chart.js hanya untuk Admin / Engineer --}}
    @if (!$isRequester)
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            const categoryLabels = @json($byCategory->pluck('code'));
            const categoryData = @json($byCategory->pluck('tickets_count'));

            const statusLabels = @json(array_keys($statusCounts));
            const statusData = @json(array_values($statusCounts));

            const priorityLabels = @json(array_keys($priorityCounts));
            const priorityData = @json(array_values($priorityCounts));

            // Category bar
            new Chart(document.getElementById('chartCategory'), {
                type: 'bar',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        data: categoryData,
                        backgroundColor: '#4f46e5'
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            precision: 0
                        }
                    }
                }
            });

            // Status doughnut
            new Chart(document.getElementById('chartStatus'), {
                type: 'doughnut',
                data: {
                    labels: statusLabels.map(s => s.toUpperCase()),
                    datasets: [{
                        data: statusData,
                        backgroundColor: ['#3b82f6', '#6366f1', '#eab308', '#22c55e', '#6b7280']
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Priority bar horizontal
            new Chart(document.getElementById('chartPriority'), {
                type: 'bar',
                data: {
                    labels: priorityLabels.map(p => p.toUpperCase()),
                    datasets: [{
                        data: priorityData,
                        backgroundColor: ['#10b981', '#facc15', '#f97316', '#ef4444']
                    }]
                },
                options: {
                    indexAxis: 'y',
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            precision: 0
                        }
                    }
                }
            });

            // Auto refresh dashboard setiap 60 detik
            setTimeout(() => {
                window.location.reload();
            }, 60000);
        </script>
    @endif
</x-app-layout>
