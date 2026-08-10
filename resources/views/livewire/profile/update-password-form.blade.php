<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component
{
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section>
    <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-4 mb-6">
        <div>
            <h3 class="text-lg font-medium text-slate-900 dark:text-slate-100 font-semibold">
                {{ __('Actualizar Contraseña') }}
            </h3>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                {{ __('Asegúrate de que tu cuenta esté usando una contraseña segura para proteger tus datos.') }}
            </p>
        </div>
    </div>

    <form wire:submit="updatePassword" class="space-y-6" novalidate>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <x-input-label for="update_password_current_password" :value="__('Contraseña Actual')" />
                <x-text-input wire:model="current_password" id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
                <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="update_password_password" :value="__('Nueva Contraseña')" />
                <x-text-input wire:model="password" id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="update_password_password_confirmation" :value="__('Confirmar Contraseña')" />
                <x-text-input wire:model="password_confirmation" id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="mt-6 flex flex-col-reverse sm:flex-row justify-end gap-3 items-center">
            <x-action-message class="text-green-600 dark:text-green-400 font-semibold mr-2" on="password-updated">
                {{ __('Guardado con éxito.') }}
            </x-action-message>
            <x-primary-button class="w-full sm:w-auto justify-center">
                {{ __('Guardar') }}
            </x-primary-button>
        </div>
    </form>
</section>
