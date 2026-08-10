<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Perfil de Usuario') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-card>
                <livewire:profile.update-profile-information-form />
            </x-card>

            <x-card>
                <livewire:profile.update-password-form />
            </x-card>
        </div>
    </div>
</x-app-layout>
