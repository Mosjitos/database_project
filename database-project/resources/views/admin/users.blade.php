<x-app-layout>
    <div class="max-w-7xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-8">
        <div class="flex justify-between items-center border-b border-[#DBE2EF] pb-4">
            <h1 class="text-3xl font-bold text-[#112D4E] dark:text-[#DBE2EF]">👥 Manage Users</h1>
            <a href="{{ route('admin.dashboard') }}"
                class="text-sm text-[#3F72AF] hover:text-[#112D4E] font-semibold transition">← Back to Dashboard</a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-md shadow">{{ session('success') }}</div>
        @endif

        <table class="min-w-full border border-[#DBE2EF] dark:border-gray-700 rounded-lg overflow-hidden">
            <thead class="bg-[#DBE2EF] dark:bg-gray-900">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#112D4E] uppercase">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#112D4E] uppercase">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#112D4E] uppercase">Email</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#112D4E] uppercase">Role</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-[#112D4E] uppercase">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                @forelse ($users as $user)
                    <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $user->id }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-sm">
                            <form method="POST" action="{{ route('admin.users.updateRole', $user->id) }}" class="flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="role" onchange="this.form.submit()"
                                    class="border border-[#DBE2EF] rounded-md px-2 py-1 text-sm text-[#112D4E]">
                                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>user</option>
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>admin</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                                  onsubmit="return confirm('Delete user {{ $user->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-md">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500 dark:text-gray-400">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
