<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Users Management') }}
            </h2>
            <a href="{{ route('users.create') }}"
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                + Add User
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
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
                <div class="p-6 text-gray-900">
                    <table class="w-full text-sm border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-xs text-gray-500 uppercase">
                                <th class="border-b border-gray-200 px-3 py-2 text-left">Name</th>
                                <th class="border-b border-gray-200 px-3 py-2 text-left">Email</th>
                                <th class="border-b border-gray-200 px-3 py-2 text-left">Phone</th>
                                <th class="border-b border-gray-200 px-3 py-2 text-left">Role</th>
                                <th class="border-b border-gray-200 px-3 py-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="border-b border-gray-100 px-3 py-2">
                                        {{ $user->name }}
                                    </td>
                                    <td class="border-b border-gray-100 px-3 py-2 text-xs">
                                        {{ $user->email }}
                                    </td>
                                    <td class="border-b border-gray-100 px-3 py-2 text-xs">
                                        {{ $user->phone ?? '-' }}
                                    </td>
                                    <td class="border-b border-gray-100 px-3 py-2 text-xs capitalize">
                                        {{ $user->role }}
                                    </td>
                                    <td class="border-b border-gray-100 px-3 py-2 text-right text-xs">
                                        <a href="{{ route('users.edit', $user) }}"
                                            class="inline-flex items-center px-3 py-1.5 rounded-md border border-indigo-500 text-indigo-600 bg-white hover:bg-indigo-50">
                                            Edit
                                        </a>
                                        <form action="{{ route('users.destroy', $user) }}" method="POST"
                                            class="inline-block ml-1"
                                            onsubmit="return confirm('Yakin hapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 rounded-md border border-red-500 text-red-600 bg-white hover:bg-red-50">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-3 py-4 text-center text-sm text-gray-500">
                                        Belum ada user.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
