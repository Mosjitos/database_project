<x-app-layout>
    <div class="max-w-2xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center border-b border-[#DBE2EF] pb-4">
            <h1 class="text-3xl font-bold text-[#112D4E] dark:text-[#DBE2EF]">
                ➕ Add New User
            </h1>
            <a href="{{ route('admin.users.index') }}"
                class="text-sm text-[#3F72AF] hover:text-[#112D4E] font-semibold transition">← Back</a>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                    Full Name *
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600 @error('name') border-red-500 @enderror"
                    placeholder="e.g., John Doe">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                    Email *
                </label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600 @error('email') border-red-500 @enderror"
                    placeholder="user@example.com">
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                    Password *
                </label>
                <input type="password" name="password" required
                    class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600 @error('password') border-red-500 @enderror"
                    placeholder="Minimum 8 characters">
                @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                    Confirm Password *
                </label>
                <input type="password" name="password_confirmation" required
                    class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600"
                    placeholder="Confirm password">
            </div>

            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                    Role *
                </label>
                <select name="role" required
                    class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600">
                    <option value="">Select Role</option>
                    <option value="user" selected>User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 border-t border-[#DBE2EF] dark:border-gray-700 pt-6">
                <a href="{{ route('admin.users.index') }}"
                    class="border border-[#3F72AF] text-[#3F72AF] hover:bg-[#3F72AF] hover:text-white transition px-6 py-2 rounded-md font-semibold flex-1 text-center">
                    Cancel
                </a>
                <button type="submit"
                    class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-6 py-2 rounded-lg flex-1">
                    💾 Create User
                </button>
            </div>
        </form>
    </div>
</x-app-layout>