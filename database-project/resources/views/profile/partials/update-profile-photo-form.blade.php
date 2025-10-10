<section class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md mt-8">
    <header class="mb-6 border-b border-[#DBE2EF] pb-3">
        <h2 class="text-2xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
            📸 {{ __('Profile Photo') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Update your profile picture to personalize your account.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PATCH')

        {{-- File Input --}}
        <div>
            <x-input-label for="profile_photo" :value="__('Upload New Photo')" class="text-[#112D4E] font-semibold" />
            <input type="file" name="profile_photo" id="profile_photo"
                class="mt-2 block w-full text-sm text-[#112D4E] bg-[#F9F7F7] border border-[#DBE2EF] rounded-lg cursor-pointer
                       focus:outline-none focus:ring-2 focus:ring-[#3F72AF] focus:border-[#3F72AF] file:mr-4 file:py-2 file:px-4
                       file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#3F72AF] file:text-white
                       hover:file:bg-[#112D4E] transition duration-150 ease-in-out" />
            <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />
        </div>

        {{-- Save Button --}}
        <div class="flex items-center gap-4">
            <x-primary-button
                class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-5 py-2 rounded-lg shadow-md transition">
                {{ __('Save Photo') }}
            </x-primary-button>

            @if (session('status') === 'profile-photo-updated')
                <p x-data="{ show: true }" x-show="show" x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-[#3F72AF] font-medium">
                    {{ __('✔ Saved!') }}
                </p>
            @endif
        </div>
    </form>

    {{-- Current Photo Preview --}}
    @if ($user->profile_photo)
        <div class="mt-8">
            <x-input-label for="current_photo" :value="__('Current Profile Photo')" class="text-[#112D4E] font-semibold" />
            <div class="mt-3 flex items-center gap-4">
                <img src="{{ route('user.photo', ['filename' => $user->profile_photo]) }}"
                    alt="Profile Photo"
                    class="w-32 h-32 object-cover rounded-full border-4 border-[#DBE2EF] shadow-md hover:scale-105 transition-transform duration-300">
                <p class="text-sm text-gray-600 dark:text-gray-400 italic">
                    {{ __('This is your current profile picture.') }}
                </p>
            </div>
        </div>
    @endif
</section>
