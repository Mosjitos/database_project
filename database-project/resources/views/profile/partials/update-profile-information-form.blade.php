<section class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md">
    <header class="mb-6 border-b border-[#DBE2EF] pb-3">
        <h2 class="text-2xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
            👤 {{ __('Profile Information') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        {{-- Name --}}
        <div>
            <x-input-label for="name" :value="__('Name')" class="text-[#112D4E] font-semibold" />
            <x-text-input id="name" name="name" type="text"
                class="mt-1 block w-full text-[#112D4E] border-[#DBE2EF] focus:border-[#3F72AF] focus:ring-[#3F72AF] rounded-lg shadow-sm"
                :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- Email --}}
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-[#112D4E] font-semibold" />
            <x-text-input id="email" name="email" type="email"
                class="mt-1 block w-full text-[#112D4E] border-[#DBE2EF] focus:border-[#3F72AF] focus:ring-[#3F72AF] rounded-lg shadow-sm"
                :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            {{-- Verification Notice --}}
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-gray-700 dark:text-gray-300">
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification"
                            class="ml-1 underline text-sm text-[#3F72AF] hover:text-[#112D4E] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#3F72AF]">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            ✅ {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Save Button --}}
        <div class="flex items-center gap-4">
            <x-primary-button
                class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-5 py-2 rounded-lg shadow-md">
                {{ __('Save Changes') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-[#3F72AF] font-medium">
                    {{ __('✔ Saved!') }}
                </p>
            @endif
        </div>
    </form>
</section>
