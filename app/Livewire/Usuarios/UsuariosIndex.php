<?php

declare(strict_types=1);

namespace App\Livewire\Usuarios;

use App\Models\User;
use App\Repositories\User\UserListRepository;
use App\Services\BitacoraService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class UsuariosIndex extends Component
{
    use WithPagination;
    use AuthorizesRequests;

    public string $search = '';
    public string $status = '';
    public int $perPage = 15;

    // Propiedades para modal de confirmación de inactivación
    public bool $confirmModal = false;
    public ?int $selectedUserId = null;
    public string $selectedUserName = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
        'perPage' => ['except' => 15],
    ];

    /**
     * Resetea la paginación al cambiar la cantidad por página.
     */
    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    /**
     * Resetea la paginación al realizar una nueva búsqueda.
     */
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Resetea la paginación al cambiar el filtro de estado.
     */
    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    /**
     * Prepara la inactivación del usuario mostrando el modal de confirmación.
     */
    public function selectForDeactivation(int $userId, string $userName, UserListRepository $listRepository): void
    {
        $usuario = $listRepository->findOrFail($userId);
        $this->authorize('deactivate', $usuario);
 
        $this->selectedUserId = $userId;
        $this->selectedUserName = $userName;
        $this->confirmModal = true;
    }
 
    /**
     * Confirma e inactiva al usuario seleccionado.
     */
    public function confirmDeactivation(UserListRepository $listRepository): void
    {
        if (!$this->selectedUserId) {
            return;
        }

        $usuario = $listRepository->findOrFail($this->selectedUserId);
        $this->authorize('deactivate', $usuario);

        $valoresAnteriores = $usuario->toArray();
        $usuarioInactivado = $listRepository->deactivate($usuario);

        BitacoraService::registrar(
            auditable: $usuarioInactivado,
            accion: 'inactivación de usuario',
            valoresAnteriores: $valoresAnteriores,
            valoresNuevos: $usuarioInactivado->toArray()
        );

        $this->confirmModal = false;
        $this->selectedUserId = null;
        $this->selectedUserName = '';

        session()->flash('success', "El usuario '{$usuarioInactivado->nombre} {$usuarioInactivado->apellido}' ha sido inactivado.");
    }

    /**
     * Activa directamente a un usuario.
     */
    public function activarUsuario(int $userId, UserListRepository $listRepository): void
    {
        $usuario = $listRepository->findOrFail($userId);
        $this->authorize('activate', $usuario);

        $valoresAnteriores = $usuario->toArray();
        $usuarioActivado = $listRepository->activate($usuario);

        BitacoraService::registrar(
            auditable: $usuarioActivado,
            accion: 'activación de usuario',
            valoresAnteriores: $valoresAnteriores,
            valoresNuevos: $usuarioActivado->toArray()
        );

        session()->flash('success', "El usuario '{$usuarioActivado->nombre} {$usuarioActivado->apellido}' ha sido activado.");
    }

    public function render(UserListRepository $listRepository)
    {
        $usuarios = $listRepository->paginate([
            'search' => $this->search,
            'status' => $this->status,
        ], $this->perPage);

        return view('livewire.usuarios.usuarios-index', [
            'usuarios' => $usuarios,
        ])->layout('layouts.app');
    }
}
