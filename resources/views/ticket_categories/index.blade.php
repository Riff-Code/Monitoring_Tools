<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Master Ticket Category') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if (session('success'))
                        <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Daftar Kategori Ticket
                        </h3>
                        <a href="{{ route('ticket-categories.create') }}"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            + Add
                        </a>
                    </div>

                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr
                                        class="bg-blue-600 text-white text-left text-xs font-semibold uppercase tracking-wider">
                                        <th class="px-3 py-2">#</th>
                                        <th class="px-3 py-2">Code</th>
                                        <th class="px-3 py-2">Name</th>
                                        <th class="px-3 py-2">Description</th>
                                        <th class="px-3 py-2">Active</th>
                                        <th class="px-3 py-2 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($categories as $category)
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-3 py-2">
                                                {{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}
                                            </td>
                                            <td class="px-3 py-2 font-mono font-semibold">
                                                {{ $category->code }}
                                            </td>
                                            <td class="px-3 py-2">
                                                {{ $category->name }}
                                            </td>
                                            <td class="px-3 py-2 text-gray-600">
                                                {{ $category->description }}
                                            </td>
                                            <td class="px-3 py-2">
                                                @if ($category->is_active)
                                                    <span
                                                        class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                        Y
                                                    </span>
                                                @else
                                                    <span
                                                        class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-700">
                                                        N
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-2 text-right space-x-2">
                                                <a href="{{ route('ticket-categories.edit', $category) }}"
                                                    class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-md border border-yellow-400 text-yellow-700 hover:bg-yellow-50">
                                                    Edit
                                                </a>

                                                <form action="{{ route('ticket-categories.destroy', $category) }}"
                                                    method="POST" class="inline"
                                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-md border border-red-500 text-red-600 hover:bg-red-50">
                                                        Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-3 py-4 text-center text-gray-500">
                                                Belum ada kategori ticket.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="px-3 py-2 border-t border-gray-200 bg-gray-50">
                            {{ $categories->links() }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
