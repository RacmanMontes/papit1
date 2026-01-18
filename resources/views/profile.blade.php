<x-app-layout>
  

    <div class="py-12 w-full">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Combined Profile Section -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <header class="mb-8">
                        <h2 class="text-lg font-medium text-gray-900">
                            {{ __('Profile Information') }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __("Update your account's profile information and profile picture.") }}
                        </p>
                    </header>

                    <!-- Profile Picture on top -->
                    <div class="mb-8">
                        <h3 class="text-md font-medium text-gray-900 mb-4">
                            {{ __('Profile Picture') }}
                        </h3>
                        <livewire:profile-picture-upload />
                    </div>

                    <!-- Profile Information Form below -->
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h3 class="text-md font-medium text-gray-900 mb-4">
                            {{ __('Profile Details') }}
                        </h3>
                        <livewire:profile.update-profile-information-form />
                    </div>
                </div>
            </div>

            <!-- Update Password Section -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <!-- Delete Account Section -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>