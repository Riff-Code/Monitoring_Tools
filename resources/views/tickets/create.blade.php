<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Create Ticket') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Info singkat / hint --}}
                    <p class="text-sm text-gray-500 mb-4">
                        Isi formulir di bawah untuk membuat ticket baru. Field bertanda * wajib diisi.
                    </p>

                    <form action="{{ route('tickets.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="grid md:grid-cols-2 gap-4">
                            {{-- Category --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Category *
                                </label>
                                <select name="ticket_category_id"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full @error('ticket_category_id') border-red-500 @enderror">
                                    <option value="">-- pilih kategori --</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ old('ticket_category_id') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->code }} - {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ticket_category_id')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Title --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Title *
                                </label>
                                <input type="text" name="title" value="{{ old('title') }}"
                                    placeholder="Contoh: Masalah WIFI lantai 28"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full @error('title') border-red-500 @enderror">
                                @error('title')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Short Description --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Short Description *
                                </label>
                                <input type="text" name="short_description" value="{{ old('short_description') }}"
                                    placeholder="Ringkasan singkat masalah"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full @error('short_description') border-red-500 @enderror">
                                @error('short_description')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Description --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Description
                                </label>
                                <textarea name="description" rows="4" placeholder="Detail lengkap kronologi, error message, lokasi, dsb."
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Priority --}}
                            <div class="md:col-span-2 md:flex md:items-center md:justify-between gap-4">
                                <div class="w-full md:w-1/2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Priority *
                                    </label>
                                    <select name="priority"
                                        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full @error('priority') border-red-500 @enderror">
                                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low
                                        </option>
                                        <option value="medium"
                                            {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Medium
                                        </option>
                                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High
                                        </option>
                                        <option value="critical" {{ old('priority') == 'critical' ? 'selected' : '' }}>
                                            Critical</option>
                                    </select>
                                    @error('priority')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="w-full md:w-1/2 mt-3 md:mt-6 text-xs text-gray-500">
                                    <p class="font-semibold mb-1">Info SLA (summary):</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        <li>Low: assign ≤ 15 menit, selesai ≤ 48 jam</li>
                                        <li>Medium: assign ≤ 15 menit, selesai ≤ 24 jam</li>
                                        <li>High: assign ≤ 10 menit, selesai ≤ 16 jam</li>
                                        <li>Critical: assign ≤ 5 menit, selesai ≤ 8 jam</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Assignment Group (optional)
                                </label>
                                <select name="assignment_group_id"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full @error('assignment_group_id') border-red-500 @enderror">
                                    <option value="">-- tidak ada group khusus --</option>
                                    @foreach ($assignmentGroups as $group)
                                        <option value="{{ $group->id }}"
                                            {{ old('assignment_group_id') == $group->id ? 'selected' : '' }}>
                                            {{ $group->code }} - {{ $group->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('assignment_group_id')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-gray-100 mt-4">
                            <a href="{{ route('tickets.index') }}"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-xs font-semibold text-gray-700 bg-white hover:bg-gray-50">
                                ← Back
                            </a>

                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Save Ticket
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
