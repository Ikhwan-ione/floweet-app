<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-red-500 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Update Profile Information -->
            <div class="p-6 bg-white shadow-md sm:rounded-lg">
                <div class="max-w-xl mx-auto">
                    @include('profile.partials.update-profile-information-form', [
                        'buttonClass' => 'bg-red-500 hover:bg-red-600 text-white'
                    ])
                </div>
            </div>

            <!-- Update Password -->
            <div class="p-6 bg-white shadow-md sm:rounded-lg">
                <div class="max-w-xl mx-auto">
                    @include('profile.partials.update-password-form', [
                        'buttonClass' => 'bg-red-500 hover:bg-red-600 text-white'
                    ])
                </div>
            </div>

            <!-- Delete Account -->
            <div class="p-6 bg-white shadow-md sm:rounded-lg">
                <div class="max-w-xl mx-auto">
                    @include('profile.partials.delete-user-form', [
                        'buttonClass' => 'bg-red-500 hover:bg-red-600 text-white'
                    ])
                </div>
            </div>
        </div>
    </div>
</x-app-layout>