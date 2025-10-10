<section class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md mt-8 space-y-6">
    <header class="mb-4 border-b border-[#DBE2EF] pb-3">
        <h2 class="text-2xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
            ⚠️ {{ __('Delete Account') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Once your account is deleted, all of its resources and data will be permanently removed. Please download any important information before proceeding.') }}
        </p>
    </header>

    {{-- Delete Button --}}
    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-2 rounded-lg shadow-md transition duration-150 ease-in-out">
        {{ __('Delete Account') }}
    </x-danger-button>

    {{-- Modal --}}
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-white dark:bg-gray-800 rounded-lg">
            @csrf
            @method('delete')

            <h2 class="text-xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                {{ __('Once your account is deleted, all of its data will be permanently removed. Please enter your password to confirm deletion.') }}
            </p>

            {{-- Password Input --}}
            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Password') }}" class="text-[#112D4E] font-semibold" />
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-2 block w-full text-[#112D4E] border-[#DBE2EF] focus:border-red-500 focus:ring-red-500 rounded-lg shadow-sm"
                    placeholder="{{ __('Enter your password') }}"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            {{-- Buttons --}}
            <div class="mt-8 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')"
                    class="border border-[#DBE2EF] text-[#112D4E] hover:bg-[#DBE2EF] hover:text-[#112D4E] transition rounded-lg px-4 py-2">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button
                    class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg shadow-md transition">
                    {{ __('Yes, Delete Account') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
