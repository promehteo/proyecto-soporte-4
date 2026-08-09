<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ $form->rol ? __('Editar Rol') : __('Registrar Rol') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-card>
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-4 mb-6">
                    <div>
                        <h3 class="text-lg font-medium text-slate-900 dark:text-slate-100 font-semibold">
                            {{ $form->rol ? __('Editar Información del Rol') : __('Información General') }}
                        </h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            {{ $form->rol ? __('Modifique los datos técnicos del rol.') : __('Cree una nueva clasificación para el control de accesos del sistema.') }}
                        </p>
                    </div>
                </div>

                <div class="w-full">
                    <form wire:submit="save" novalidate>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            {{-- Nombre del Rol --}}
                            <div>
                                <x-input-label for="nombre_rol" :value="__('Nombre del Rol')" />
                                <x-text-input
                                    id="nombre_rol"
                                    type="text"
                                    wire:model.live.debounce.250ms="form.nombre_rol"
                                    class="mt-1 block w-full"
                                    required
                                    autofocus />
                                <x-input-error class="mt-2" :messages="$errors->get('form.nombre_rol')" />
                            </div>

                            {{-- Clave del Rol --}}
                            <div>
                                <x-input-label for="clave_rol" :value="__('Clave Técnica')" />
                                <x-text-input
                                    id="clave_rol"
                                    type="text"
                                    wire:model.live.debounce.250ms="form.clave_rol"
                                    class="mt-1 block w-full"
                                    placeholder="ej: supervisor_ventas"
                                    required />
                                <x-input-error class="mt-2" :messages="$errors->get('form.clave_rol')" />
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="mt-6 flex flex-col-reverse sm:flex-row justify-end gap-3">
                            <a href="{{ route('roles.index') }}"
                                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150 w-full sm:w-auto"
                                wire:navigate>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Volver
                            </a>
                            <x-primary-button class="w-full sm:w-auto justify-center">
                                {{ $form->rol ? __('Guardar Cambios') : __('Registrar') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </x-card>
        </div>
    </div>
</div>
