<x-app-layout>
    <div class="max-w-7xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-8">
       <!-- Header -->
        <div class="flex justify-between items-center border-b border-[#DBE2EF] pb-4">
            <h1 class="text-3xl font-bold text-[#112D4E] dark:text-[#DBE2EF]">
                👥 Manage Users
            </h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.dashboard') }}"
                    class="text-sm text-[#3F72AF] hover:text-[#112D4E] font-semibold transition px-3 py-2 border border-[#3F72AF] rounded">
                    ← Back
                </a>
                <a href="{{ route('admin.users.create') }}"
                    class="bg-[#3F72AF] hover:bg-[#112D4E] text-white px-4 py-2 rounded-lg font-semibold transition">
                    + Add User
                </a>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-md shadow flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="font-bold">×</button>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-md shadow flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="font-bold">×</button>
            </div>
        @endif

        <!-- Filter Section -->
        <form method="GET" class="bg-[#F9F7F7] dark:bg-gray-900 p-4 rounded-lg flex gap-3 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..."
                class="flex-1 min-w-[200px] border border-[#DBE2EF] rounded-md px-3 py-2 text-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white">
            
            <select name="role" class="border border-[#DBE2EF] rounded-md px-3 py-2 text-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                <option value="">All Roles</option>
                <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>

            <button type="submit" class="bg-[#3F72AF] hover:bg-[#112D4E] text-white px-4 py-2 rounded-md font-semibold transition">
                🔍 Filter
            </button>
            
            <a href="{{ route('admin.users.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-md font-semibold transition">
                Clear
            </a>
        </form>

        <!-- Users Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-[#DBE2EF] dark:border-gray-700 rounded-lg overflow-hidden">
                <thead class="bg-[#DBE2EF] dark:bg-gray-900">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Name</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Email</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Role</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Joined</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold text-[#112D4E] uppercase">Actions</th>
                    </tr>
                </thead>

                <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                    @forelse ($users as $user)
                        <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $user->id }}</td>
                            <td class="px-4 py-3 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $user->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $user->email }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if ($user->role === 'admin')
                                    <span class="px-2.5 py-1 text-purple-800 bg-purple-100 dark:bg-purple-700/30 dark:text-purple-300 rounded-full text-xs font-semibold">
                                        ⭐ Admin
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-blue-800 bg-blue-100 dark:bg-blue-700/30 dark:text-blue-300 rounded-full text-xs font-semibold">
                                        User
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-1 flex-wrap">
                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                        class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-1.5 rounded-md">
                                        ✏️ Edit
                                    </a>

                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="inline"
                                            onsubmit="return confirm('Delete user {{ $user->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-md">
                                                🗑️ Delete
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-xs font-semibold px-3 py-1.5">(You)</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-500 dark:text-gray-400">
                                <p class="text-lg mb-2">👥 No users found</p>
                                <p class="text-sm">Create your first user to get started</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
            <div class="mt-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-app-layout>