<?php

declare(strict_types=1);

namespace App\Livewire\Usuarios;

use App\Livewire\Forms\UserForm as UserFormObject;
use App\Models\User;
use App\Repositories\User\UserFormRepository;
use App\Repositories\User\UserListRepository;
use App\Services\BitacoraService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class UserForm extends Component
{
    use AuthorizesRequests;

    public UserFormObject $form;

    /**
     * Valida reactivamente el campo modificado.
     */
    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function mount(?int $usuario = null, UserListRepository $listRepository): void
    {
        if ($usuario) {
            $usuarioModel = $listRepository->findOrFail($usuario);
            $this->authorize('update', $usuarioModel);
            $this->form->setUser($usuarioModel);
        } else {
            $this->authorize('create', User::class);
        }
    }

    /**
     * Guarda la información (Crear o Editar).
     */
    public function save(UserFormRepository $formRepository)
    {
        $valoresAnteriores = $this->form->usuario ? $this->form->usuario->toArray() : null;
        $data = $this->form->validate();

        if ($this->form->usuario) {
            // Modo Edición
            $cambioPassword = false;
            if (!empty($this->form->password)) {
                $data['password'] = Hash::make($this->form->password);
                $cambioPassword = true;
            } else {
                unset($data['password']);
            }

            $usuarioActualizado = $formRepository->update($this->form->usuario, $data);

            BitacoraService::registrar(
                auditable: $usuarioActualizado,
                accion: $cambioPassword ? 'cambio de contraseña' : 'edición de usuario',
                valoresAnteriores: $valoresAnteriores,
                valoresNuevos: $usuarioActualizado->toArray()
            );

            session()->flash('success', "El usuario '{$usuarioActualizado->nombre} {$usuarioActualizado->apellido}' ha sido editado correctamente.");
        } else {
            // Modo Creación
            $data['password'] = Hash::make($this->form->password);
            $data['status'] = 1;

            $usuarioCreado = $formRepository->create($data);

            BitacoraService::registrar(
                auditable: $usuarioCreado,
                accion: 'registro de usuario',
                valoresAnteriores: null,
                valoresNuevos: $usuarioCreado->toArray()
            );

            session()->flash('success', "El usuario '{$usuarioCreado->nombre} {$usuarioCreado->apellido}' ha sido registrado correctamente.");
        }

        return $this->redirectRoute('usuarios.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.usuarios.user-form')->layout('layouts.app');
    }
}
