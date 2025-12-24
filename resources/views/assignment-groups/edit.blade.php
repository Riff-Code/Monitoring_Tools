<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Assignment Group') }}
            </h2>
            <a href="{{ route('assignment-groups.index') }}"
                class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold border border-gray-300 text-gray-700 bg-white hover:bg-gray-50">
                ← Back
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('assignment-groups.update', $group) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Code *
                                </label>
                                <input type="text" name="code" value="{{ old('code', $group->code) }}"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full @error('code') border-red-500 @enderror">
                                @error('code')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Name *
                                </label>
                                <input type="text" name="name" value="{{ old('name', $group->name) }}"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Description
                            </label>
                            <textarea name="description" rows="3"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full @error('description') border-red-500 @enderror">{{ old('description', $group->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="inline-flex items-center text-sm text-gray-700">
                                <input type="checkbox" name="is_active" value="1"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm"
                                    {{ old('is_active', $group->is_active) ? 'checked' : '' }}>
                                <span class="ml-2">Active</span>
                            </label>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Members (Engineer)
                            </label>
                            <div class="border border-gray-300 rounded-md p-2 h-48 overflow-y-auto">
                                @forelse($engineers as $eng)
                                    <label class="flex items-center text-xs text-gray-700 mb-1">
                                        <input type="checkbox" name="users[]" value="{{ $eng->id }}"
                                            class="rounded border-gray-300 text-indigo-600 shadow-sm mr-2"
                                            {{ in_array($eng->id, old('users', $selectedUsers)) ? 'checked' : '' }}>
                                        {{ $eng->name }} ({{ $eng->email }})
                                    </label>
                                @empty
                                    <p class="text-xs text-gray-500">Belum ada engineer.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-gray-100 mt-4">
                            <a href="{{ route('assignment-groups.index') }}"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-xs font-semibold text-gray-700 bg-white hover:bg-gray-50">
                                ← Back
                            </a>

                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                Update Group
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
