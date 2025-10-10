<section class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md mt-8">
    <header class="mb-6 border-b border-[#DBE2EF] pb-3">
        <h2 class="text-2xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
            🔐 {{ __('Update Password') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        {{-- Current Password --}}
        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" class="text-[#112D4E] font-semibold" />
            <x-text-input id="update_password_current_password" name="current_password" type="password"
                class="mt-1 block w-full text-[#112D4E] border-[#DBE2EF] focus:border-[#3F72AF] focus:ring-[#3F72AF] rounded-lg shadow-sm"
                autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        {{-- New Password --}}
        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" class="text-[#112D4E] font-semibold" />
            <x-text-input id="update_password_password" name="password" type="password"
                class="mt-1 block w-full text-[#112D4E] border-[#DBE2EF] focus:border-[#3F72AF] focus:ring-[#3F72AF] rounded-lg shadow-sm"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        {{-- Confirm Password --}}
        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" class="text-[#112D4E] font-semibold" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                class="mt-1 block w-full text-[#112D4E] border-[#DBE2EF] focus:border-[#3F72AF] focus:ring-[#3F72AF] rounded-lg shadow-sm"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- Save Button --}}
        <div class="flex items-center gap-4">
            <x-primary-button
                class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-5 py-2 rounded-lg shadow-md transition">
                {{ __('Save Changes') }}
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-[#3F72AF] font-medium">
                    {{ __('✔ Password Updated!') }}
                </p>
            @endif
        </div>
    </form>
</section>
