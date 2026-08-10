<?php

declare(strict_types=1);

namespace App\Livewire\Usuarios;

use App\Models\User;
use App\Repositories\User\UserRolesRepository;
use App\Repositories\User\UserListRepository;
use App\Services\BitacoraService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class UsuarioRoles extends Component
{
    use AuthorizesRequests;

    public User $usuario;
    public array $rolesSeleccionados = [];

    public function mount(UserListRepository $listRepository, UserRolesRepository $rolesRepository, User $usuario): void
    {
        $this->authorize('assignRoles', $usuario);
        
        $this->usuario = $usuario;
        $this->rolesSeleccionados = $rolesRepository->getAssignedRoleIds($usuario->id_user);
    }

    /**
     * Guarda la asignación de roles.
     */
    public function save(UserRolesRepository $rolesRepository)
    {
        $this->authorize('assignRoles', $this->usuario);

        // 1. Validar que el usuario esté activo
        if ((int) $this->usuario->status !== 1) {
            $this->addError('roles', 'El usuario seleccionado debe estar activo para asignarle roles.');
            return;
        }

        $rolesEnviados = array_map('intval', $this->rolesSeleccionados);
        $adminRol = $rolesRepository->getAdminRole();
        $adminRolId = $adminRol?->id_rol;

        // 2. Prevenir remover el último administrador activo
        if ($this->usuario->hasRole('admin') && !in_array($adminRolId, $rolesEnviados, true)) {
            $otrosAdminsActivos = $rolesRepository->countOtherActiveAdmins($this->usuario->id_user);

            if ($otrosAdminsActivos === 0) {
                $this->addError('roles', 'No se puede quitar el rol Administrador a este usuario porque es el único administrador activo del sistema.');
                return;
            }
        }

        // 3. Sincronizar roles
        $anterioresPivote = $rolesRepository->getPivotState($this->usuario->id_user);
        $nuevosPivote = $rolesRepository->syncRoles($this->usuario, $rolesEnviados);

        BitacoraService::registrar(
            auditable: $this->usuario,
            accion: 'asignación de roles a usuario',
            valoresAnteriores: ['roles_pivote' => $anterioresPivote],
            valoresNuevos: ['roles_pivote' => $nuevosPivote]
        );

        session()->flash('success', "Los roles del usuario '{$this->usuario->nombre} {$this->usuario->apellido}' han sido actualizados correctamente.");

        return $this->redirectRoute('usuarios.index', navigate: true);
    }

    public function render(UserRolesRepository $rolesRepository)
    {
        $rolesActivos = $rolesRepository->getActiveRolesForSelect();

        return view('livewire.usuarios.usuario-roles', [
            'rolesActivos' => $rolesActivos,
        ])->layout('layouts.app');
    }
}
