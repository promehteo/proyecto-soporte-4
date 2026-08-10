<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component
{
    public string $nombre = '';
    public string $apellido = '';
    public ?int $cedula = null;
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();
        $this->nombre = $user->nombre;
        $this->apellido = $user->apellido;
        $this->cedula = $user->cedula;
        $this->email = $user->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'cedula' => ['nullable', 'integer'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class, 'email')->ignore($user->id_user, 'id_user')],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', nombre: $user->nombre);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function sendVerification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section>
    <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-4 mb-6">
        <div>
            <h3 class="text-lg font-medium text-slate-900 dark:text-slate-100 font-semibold">
                {{ __('Información de Perfil') }}
            </h3>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                {{ __("Actualiza la información de tu cuenta, datos personales y dirección de correo electrónico.") }}
            </p>
        </div>
    </div>

    <form wire:submit="updateProfileInformation" class="space-y-6" novalidate>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Nombre --}}
            <div>
                <x-input-label for="nombre" :value="__('Nombre')" />
                <x-text-input wire:model.live.debounce.250ms="nombre" id="nombre" name="nombre" type="text" class="mt-1 block w-full" required autofocus autocomplete="given-name" />
                <x-input-error class="mt-2" :messages="$errors->get('nombre')" />
            </div>

            {{-- Apellido --}}
            <div>
                <x-input-label for="apellido" :value="__('Apellido')" />
                <x-text-input wire:model.live.debounce.250ms="apellido" id="apellido" name="apellido" type="text" class="mt-1 block w-full" required autocomplete="family-name" />
                <x-input-error class="mt-2" :messages="$errors->get('apellido')" />
            </div>

            {{-- Cédula --}}
            <div>
                <x-input-label for="cedula" :value="__('Cédula')" />
                <x-text-input wire:model.live.debounce.250ms="cedula" id="cedula" name="cedula" type="number" class="mt-1 block w-full" />
                <x-input-error class="mt-2" :messages="$errors->get('cedula')" />
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Correo Electrónico --}}
            <div>
                <x-input-label for="email" :value="__('Correo Electrónico')" />
                <x-text-input wire:model.live.debounce.250ms="email" id="email" name="email" type="email" class="mt-1 block w-full" required autocomplete="email" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                    <div>
                        <p class="text-sm mt-2 text-slate-800 dark:text-slate-200">
                            {{ __('Tu dirección de correo no está verificada.') }}

                            <button wire:click.prevent="sendVerification" class="underline text-sm text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                                {{ __('Haz clic aquí para reenviar el correo de verificación.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                                {{ __('Se ha enviado un nuevo enlace de verificación a tu correo electrónico.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="mt-6 flex flex-col-reverse sm:flex-row justify-end gap-3 items-center">
            <x-action-message class="text-green-600 dark:text-green-400 font-semibold mr-2" on="profile-updated">
                {{ __('Guardado con éxito.') }}
            </x-action-message>
            <x-primary-button class="w-full sm:w-auto justify-center">
                {{ __('Guardar') }}
            </x-primary-button>
        </div>
    </form>
</section>
