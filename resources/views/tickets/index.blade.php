<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tickets') }}
            </h2>

            {{-- FORM FILTER + EXPORT + ADD --}}
            <form method="GET" action="{{ route('tickets.index') }}"
                class="flex flex-col sm:flex-row gap-2 sm:items-end">

                {{-- Tanggal Mulai --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">
                        Tanggal Mulai
                    </label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}"
                        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md text-xs py-1 px-2">
                </div>

                {{-- Tanggal Akhir --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">
                        Tanggal Akhir
                    </label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md text-xs py-1 px-2">
                </div>

                {{-- Filter SLA --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">
                        SLA Filter
                    </label>
                    @php $slaFilter = request('sla_filter'); @endphp
                    <select name="sla_filter"
                        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md text-xs py-1 px-2">
                        <option value="">All</option>
                        <option value="assign_breach" {{ $slaFilter === 'assign_breach' ? 'selected' : '' }}>
                            Assign SLA Breach
                        </option>
                        <option value="work_breach" {{ $slaFilter === 'work_breach' ? 'selected' : '' }}>
                            Work SLA Breach
                        </option>
                        <option value="any_breach" {{ $slaFilter === 'any_breach' ? 'selected' : '' }}>
                            Any SLA Breach
                        </option>
                        <option value="sla_ok" {{ $slaFilter === 'sla_ok' ? 'selected' : '' }}>
                            SLA OK (Assign & Work)
                        </option>
                    </select>
                </div>

                {{-- Tombol Filter & Reset --}}
                <div class="flex gap-2">
                    <button type="submit"
                        class="inline-flex items-center px-3 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                        Filter
                    </button>

                    <a href="{{ route('tickets.index') }}"
                        class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-xs font-semibold text-gray-700 bg-white hover:bg-gray-50">
                        Reset
                    </a>
                </div>

                {{-- Tombol Export PDF --}}
                <a href="{{ route('tickets.export-pdf', request()->only('start_date', 'end_date', 'sla_filter')) }}"
                    class="inline-flex items-center px-3 py-2 rounded-md text-xs font-semibold border border-red-500 text-red-600 bg-white hover:bg-red-50">
                    Export PDF
                </a>
                {{-- Tombol Add Ticket --}}
                <a href="{{ route('tickets.create') }}"
                    class="inline-flex items-center px-3 py-2 rounded-md text-xs font-semibold border border-blue-500 text-blue-600 bg-white hover:bg-blue-50">
                    Add Ticket
                </a>
            </form>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-3 rounded bg-red-100 text-red-800 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900">
                    <p class="text-sm text-gray-500 mb-3">
                        Menampilkan {{ $tickets->count() }} ticket (halaman ini).
                    </p>

                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        {{-- Header tabel --}}
                        <div class="grid grid-cols-8 bg-gray-50 text-xs font-semibold text-gray-500 px-4 py-2">
                            <div class="col-span-2">Judul</div>
                            <div>Engineer</div>
                            <div>Kategori</div>
                            <div>Prioritas</div>
                            <div>Status</div>
                            <div>SLA</div>
                            <div class="text-right">Aksi</div>
                        </div>

                        {{-- Data --}}
                        @forelse($tickets as $ticket)
                            @php
                                $isAssignBreach = $ticket->assign_sla_status === 'breach';
                                $isWorkBreach = $ticket->work_sla_status === 'breach';
                                $rowClass = $isAssignBreach || $isWorkBreach ? 'bg-red-50' : 'bg-white';
                            @endphp
                            <div
                                class="grid grid-cols-8 px-4 py-3 border-t border-gray-100 items-center hover:bg-gray-50 text-sm {{ $rowClass }}">

                                {{-- Judul & waktu --}}
                                <div class="col-span-2">
                                    <div class="flex items-center gap-2">
                                        @if ($isAssignBreach || $isWorkBreach)
                                            <span class="inline-block w-2 h-2 rounded-full bg-red-500"></span>
                                        @endif
                                        <a href="{{ route('tickets.show', $ticket) }}"
                                            class="font-semibold text-gray-800 hover:text-indigo-600">
                                            {{ $ticket->title }}
                                        </a>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ optional($ticket->opened_at)->format('d M Y H:i') }}
                                    </div>
                                    <div class="text-xs text-gray-400 font-mono">
                                        {{ $ticket->ticket_number }}
                                    </div>
                                </div>

                                {{-- Engineer --}}
                                <div>
                                    <div class="text-gray-800">
                                        {{ $ticket->assignee?->name ?? '-' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $ticket->assignee?->email ?? '' }}
                                    </div>
                                </div>

                                {{-- Kategori + Group --}}
                                <div class="text-xs">
                                    <div class="capitalize text-gray-800">
                                        {{ $ticket->category?->name ?? '-' }}
                                    </div>
                                    @if ($ticket->assignmentGroup)
                                        <div class="text-[11px] text-gray-500">
                                            {{ $ticket->assignmentGroup->code }} -
                                            {{ $ticket->assignmentGroup->name }}
                                        </div>
                                    @endif
                                </div>

                                {{-- Prioritas badge --}}
                                <div>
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
                                        class="inline-flex px-2 py-1 rounded-full text-xs font-semibold {{ $prioColor }}">
                                        {{ strtoupper($ticket->priority) }}
                                    </span>
                                </div>

                                {{-- Status badge --}}
                                <div>
                                    @php
                                        $status = $ticket->status;
                                        $statusColor = match ($status) {
                                            'open' => 'bg-blue-100 text-blue-700',
                                            'in_progress' => 'bg-indigo-100 text-indigo-700',
                                            'pending' => 'bg-yellow-100 text-yellow-700',
                                            'pending_internal' => 'bg-purple-100 text-purple-700',
                                            'done' => 'bg-green-100 text-green-700',
                                            'closed' => 'bg-gray-200 text-gray-700',
                                            default => 'bg-gray-100 text-gray-700',
                                        };
                                    @endphp
                                    <span
                                        class="inline-flex px-2 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                                        {{ strtoupper(str_replace('_', ' ', $status)) }}
                                    </span>
                                </div>

                                {{-- SLA indicator --}}
                                <div class="text-xs space-y-0.5">
                                    <div>
                                        Assign:
                                        @if ($ticket->assign_sla_status === 'breach')
                                            <span class="font-semibold text-red-600">BREACH</span>
                                        @elseif($ticket->assign_sla_status === 'met')
                                            <span class="font-semibold text-green-600">MET</span>
                                        @else
                                            <span class="text-gray-600">
                                                {{ strtoupper($ticket->assign_sla_status ?? '-') }}
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        Work:
                                        @if ($ticket->work_sla_status === 'breach')
                                            <span class="font-semibold text-red-600">BREACH</span>
                                        @elseif($ticket->work_sla_status === 'met')
                                            <span class="font-semibold text-green-600">MET</span>
                                        @else
                                            <span class="text-gray-600">
                                                {{ strtoupper($ticket->work_sla_status ?? '-') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Aksi --}}

                                <div class="text-right space-x-2">
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                        class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold border border-indigo-500 text-indigo-600 bg-white hover:bg-indigo-50">
                                        Detail
                                    </a>

                                    @if (auth()->user()->isAdmin())
                                        <form action="{{ route('tickets.destroy', $ticket) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Yakin ingin menghapus ticket ini? Aksi tidak bisa dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold border border-red-500 text-red-600 bg-white hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="px-4 py-6 text-center text-gray-500 text-sm">
                                Belum ada ticket.
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4">
                        {{ $tickets->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Auto refresh setiap 60 detik --}}
    <script>
        setTimeout(() => {
            window.location.reload();
        }, 60000);
    </script>
</x-app-layout>
