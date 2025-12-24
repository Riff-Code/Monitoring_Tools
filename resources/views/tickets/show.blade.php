<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Ticket Detail') }}
            </h2>
            <a href="{{ route('tickets.index') }}"
                class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold border border-gray-300 text-gray-700 bg-white hover:bg-gray-50">
                ← Back to Tickets
            </a>
        </div>
    </x-slot>

    @php
        $assignBreach = $ticket->assign_sla_status === 'breach';
        $workBreach = $ticket->work_sla_status === 'breach';
        $hasBreach = $assignBreach || $workBreach;
    @endphp

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
                <div class="p-3 rounded bg-green-100 text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-3 rounded bg-red-100 text-red-800 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if ($hasBreach)
                <div class="p-3 rounded bg-red-100 text-red-800 text-sm border border-red-300">
                    ⚠ SLA Breach detected:
                    @if ($assignBreach)
                        <strong>Assign SLA</strong>
                    @endif
                    @if ($assignBreach && $workBreach)
                        &amp;
                    @endif
                    @if ($workBreach)
                        <strong>Work SLA</strong>
                    @endif
                </div>
            @endif

            <div class="grid md:grid-cols-3 gap-6 items-start">
                {{-- INFO TICKET --}}
                <div class="md:col-span-2 bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 space-y-4">
                        {{-- Header ticket --}}
                        <div class="flex justify-between items-start gap-4">
                            <div class="space-y-1">
                                <p class="text-xs text-gray-500 uppercase">Ticket</p>
                                <p class="font-mono text-sm text-gray-600">
                                    {{ $ticket->ticket_number }}
                                </p>
                                <p class="font-semibold text-lg text-gray-900">
                                    {{ $ticket->title }}
                                </p>
                            </div>

                            <div class="text-right space-y-2">
                                @php
                                    $status = $ticket->status;
                                    $statusColor = match ($status) {
                                        'open' => 'bg-blue-100 text-blue-700',
                                        'in_progress' => 'bg-indigo-100 text-indigo-700',
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'done' => 'bg-green-100 text-green-700',
                                        'closed' => 'bg-gray-200 text-gray-700',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                    $prioColor = match ($ticket->priority) {
                                        'critical' => 'bg-red-100 text-red-700',
                                        'high' => 'bg-orange-100 text-orange-700',
                                        'medium' => 'bg-yellow-100 text-yellow-700',
                                        'low' => 'bg-green-100 text-green-700',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp
                                <span
                                    class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                                    {{ strtoupper(str_replace('_', ' ', $status)) }}
                                </span>
                                <div>
                                    <span
                                        class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $prioColor }}">
                                        {{ strtoupper($ticket->priority) }}
                                    </span>
                                </div>
                                @if ($hasBreach)
                                    <div>
                                        <span
                                            class="inline-flex px-3 py-1 rounded-full text-[10px] font-semibold bg-red-600 text-white">
                                            SLA BREACH
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Info utama 2 kolom --}}
                        <div class="grid md:grid-cols-2 gap-4 text-sm pt-2 border-t border-gray-100 mt-2">
                            <div class="space-y-1">
                                <p class="text-gray-500 text-xs">Category</p>
                                <p class="text-gray-800">{{ $ticket->category?->name ?? '-' }}</p>

                                <p class="text-gray-500 text-xs mt-3">Assignment Group</p>
                                <p class="text-gray-800">
                                    {{ $ticket->assignmentGroup?->code ? $ticket->assignmentGroup->code . ' - ' . $ticket->assignmentGroup->name : '-' }}
                                </p>

                                <p class="text-gray-500 text-xs mt-3">Requester</p>
                                <p class="text-gray-800">{{ $ticket->requester?->name ?? '-' }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-gray-500 text-xs">Opened</p>
                                <p class="text-gray-800">
                                    {{ optional($ticket->opened_at)->format('d M Y H:i') ?? '-' }}
                                </p>

                                <p class="text-gray-500 text-xs mt-3">Assignee</p>
                                <p class="text-gray-800">{{ $ticket->assignee?->name ?? '-' }}</p>
                            </div>
                        </div>

                        {{-- Short desc & desc --}}
                        <div class="grid md:grid-cols-2 gap-4 text-sm pt-3">
                            <div>
                                <p class="text-gray-500 text-xs mb-1">Short Description</p>
                                <p class="text-gray-800">{{ $ticket->short_description }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-xs mb-1">Description</p>
                                <p class="text-gray-800 whitespace-pre-line">
                                    {{ $ticket->description ?: '-' }}
                                </p>
                            </div>
                        </div>

                        {{-- SLA Section --}}
                        @php
                            $assignClass = match ($ticket->assign_sla_status) {
                                'breach' => 'text-red-600 font-semibold',
                                'met' => 'text-green-600 font-semibold',
                                default => 'text-gray-800',
                            };
                            $workClass = match ($ticket->work_sla_status) {
                                'breach' => 'text-red-600 font-semibold',
                                'met' => 'text-green-600 font-semibold',
                                default => 'text-gray-800',
                            };
                        @endphp

                        <div class="grid md:grid-cols-2 gap-4 text-sm pt-4 border-t border-gray-100 mt-2">
                            <div>
                                <p class="font-semibold text-gray-800 mb-1">SLA Assign</p>
                                <p class="text-gray-600 text-xs">
                                    Target: {{ $ticket->assign_sla_minutes }} menit
                                </p>
                                <p class="text-gray-600 text-xs">
                                    Due: {{ optional($ticket->assign_sla_due_at)->format('d M Y H:i') ?? '-' }}
                                </p>
                                <p class="text-gray-600 text-xs">
                                    Assigned: {{ optional($ticket->assigned_at)->format('d M Y H:i') ?? '-' }}
                                </p>
                                <p class="text-xs {{ $assignClass }}">
                                    Status: {{ strtoupper($ticket->assign_sla_status ?? '-') }}
                                </p>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 mb-1">SLA Work</p>
                                <p class="text-gray-600 text-xs">
                                    Target: {{ $ticket->work_sla_minutes }} menit
                                </p>
                                <p class="text-gray-600 text-xs">
                                    Used: {{ $ticket->work_sla_used_minutes }} menit
                                </p>
                                <p class="text-gray-600 text-xs">
                                    Done: {{ optional($ticket->done_at)->format('d M Y H:i') ?? '-' }}
                                </p>
                                <p class="text-xs {{ $workClass }}">
                                    Status: {{ strtoupper($ticket->work_sla_status ?? '-') }}
                                </p>
                            </div>
                        </div>

                        <div class="pt-4 mt-2 border-t border-gray-100">
                            <a href="{{ route('tickets.index') }}"
                                class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold border border-gray-300 text-gray-700 bg-white hover:bg-gray-50">
                                ← Back to Tickets
                            </a>
                        </div>
                    </div>
                </div>

                {{-- SIDE: LOGS + ACTIONS --}}
                <div class="space-y-4">
                    {{-- Status Logs --}}
                    <div class="bg-white shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 text-sm">
                            <h3 class="font-semibold mb-3">Status Logs</h3>

                            @if ($ticket->statusLogs->isEmpty())
                                <p class="text-gray-500 text-sm">Belum ada perubahan status.</p>
                            @else
                                <div class="space-y-3">
                                    @foreach ($ticket->statusLogs as $log)
                                        <div class="flex gap-3">
                                            <div class="pt-1">
                                                <span class="block w-2 h-2 rounded-full bg-indigo-500"></span>
                                                @if (!$loop->last)
                                                    <span class="block w-px h-6 bg-indigo-200 mx-auto"></span>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500">
                                                    {{ $log->created_at->format('d M Y H:i:s') }}
                                                </p>
                                                <p class="text-xs font-semibold">
                                                    {{ strtoupper($log->to_status) }}
                                                    <span class="text-gray-500 font-normal">
                                                        ({{ $log->from_status ? 'from ' . strtoupper($log->from_status) : 'initial' }})
                                                    </span>
                                                </p>
                                                <p class="text-xs text-gray-600">
                                                    oleh {{ $log->user?->name ?? 'System' }}
                                                </p>
                                                @if ($log->note)
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        {{ $log->note }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Actions --}}
                    @php
                        $user = auth()->user();
                        $canManage = $user->isAdmin() || $user->isEngineer();
                    @endphp

                    @if ($canManage)
                        <div class="bg-white shadow-sm sm:rounded-lg">
                            <div class="p-6 text-gray-900 text-sm space-y-3">
                                <h3 class="font-semibold mb-2">Actions</h3>

                                {{-- OPEN -> IN PROGRESS --}}
                                @if ($ticket->status === 'open')
                                    <form action="{{ route('tickets.start-progress', $ticket) }}" method="POST"
                                        class="space-y-2">
                                        @csrf
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                                Assign to Engineer
                                            </label>
                                            <select name="assignee_id"
                                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full @error('assignee_id') border-red-500 @enderror">
                                                <option value="">-- pilih engineer --</option>
                                                @foreach ($engineers as $eng)
                                                    <option value="{{ $eng->id }}">{{ $eng->name }}
                                                        ({{ $eng->email }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('assignee_id')
                                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                            Start Progress
                                        </button>
                                    </form>
                                @endif

                                {{-- IN PROGRESS --}}
                                @if ($ticket->status === 'in_progress')
                                    <div class="flex flex-wrap gap-2">
                                        <form action="{{ route('tickets.set-pending', $ticket) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600">
                                                Set Pending
                                            </button>
                                        </form>

                                        <form action="{{ route('tickets.mark-done', $ticket) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                                                Mark Done
                                            </button>
                                        </form>
                                    </div>
                                @endif

                                {{-- PENDING --}}
                                @if ($ticket->status === 'pending')
                                    <form action="{{ route('tickets.resume', $ticket) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                            Resume (In Progress)
                                        </button>
                                    </form>
                                @endif

                                {{-- DONE --}}
                                @if ($ticket->status === 'done')
                                    <form action="{{ route('tickets.close', $ticket) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-900">
                                            Close Ticket
                                        </button>
                                    </form>
                                @endif

                                @if ($ticket->status === 'closed')
                                    <p class="text-gray-600 text-xs">
                                        Ticket sudah <strong>Closed</strong>, tidak bisa diubah lagi dari halaman ini.
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- Auto refresh detail (60 detik) --}}
    <script>
        setTimeout(() => {
            window.location.reload();
        }, 60000);
    </script>
</x-app-layout>
