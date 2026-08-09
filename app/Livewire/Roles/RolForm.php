<?php

declare(strict_types=1);

namespace App\Livewire\Roles;

use App\Livewire\Forms\RolForm as RolFormObject;
use App\Models\Rol;
use App\Repositories\Rol\RolFormRepository;
use App\Repositories\Rol\RolListRepository;
use App\Services\BitacoraService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class RolForm extends Component
{
    use AuthorizesRequests;

    public RolFormObject $form;

    /**
     * Valida reactivamente el campo modificado.
     */
    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function mount(?int $rol = null, RolListRepository $listRepository): void
    {
        if ($rol) {
            $rolModel = $listRepository->findOrFail($rol);
            $this->authorize('update', $rolModel);
            $this->form->setRol($rolModel);
        } else {
            $this->authorize('create', Rol::class);
        }
    }

    /**
     * Guarda el rol.
     */
    public function save(RolFormRepository $formRepository)
    {
        $valoresAnteriores = $this->form->rol ? $this->form->rol->toArray() : null;
        $data = $this->form->validate();

        if ($this->form->rol) {
            // Modo Edición
            $rolActualizado = $formRepository->update($this->form->rol, $data);

            BitacoraService::registrar(
                auditable: $rolActualizado,
                accion: 'edición de rol',
                valoresAnteriores: $valoresAnteriores,
                valoresNuevos: $rolActualizado->toArray()
            );

            session()->flash('success', "El rol '{$rolActualizado->nombre_rol}' ha sido editado correctamente.");
        } else {
            // Modo Creación
            $data['status'] = 1;
            $rolCreado = $formRepository->create($data);

            BitacoraService::registrar(
                auditable: $rolCreado,
                accion: 'registro de rol',
                valoresAnteriores: null,
                valoresNuevos: $rolCreado->toArray()
            );

            session()->flash('success', "El rol '{$rolCreado->nombre_rol}' ha sido registrado correctamente.");
        }

        return $this->redirectRoute('roles.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.roles.rol-form')->layout('layouts.app');
    }
}
