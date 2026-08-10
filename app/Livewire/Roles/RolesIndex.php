<?php

declare(strict_types=1);

namespace App\Livewire\Roles;

use App\Models\Rol;
use App\Repositories\Rol\RolListRepository;
use App\Services\BitacoraService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class RolesIndex extends Component
{
    use WithPagination;
    use AuthorizesRequests;

    public string $search = '';
    public string $status = '';
    public int $perPage = 15;

    // Propiedades para modal de confirmación
    public bool $confirmModal = false;
    public ?int $selectedRolId = null;
    public string $selectedRolName = '';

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

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function mount(): void
    {
        $this->authorize('viewAny', Rol::class);
    }

    /**
     * Muestra el modal de confirmación para inactivar un rol.
     */
    public function selectForDeactivation(int $rolId, string $rolName, RolListRepository $listRepository): void
    {
        $rol = $listRepository->findOrFail($rolId);
        $this->authorize('deactivate', $rol);

        $this->selectedRolId = $rolId;
        $this->selectedRolName = $rolName;
        $this->confirmModal = true;
    }

    /**
     * Confirma e inactiva el rol seleccionado.
     */
    public function confirmDeactivation(RolListRepository $listRepository): void
    {
        if (!$this->selectedRolId) {
            return;
        }

        $rol = $listRepository->findOrFail($this->selectedRolId);
        $this->authorize('deactivate', $rol);

        $valoresAnteriores = $rol->toArray();
        $rolInactivado = $listRepository->deactivate($rol);

        BitacoraService::registrar(
            auditable: $rolInactivado,
            accion: 'inactivación de rol',
            valoresAnteriores: $valoresAnteriores,
            valoresNuevos: $rolInactivado->toArray()
        );

        $this->confirmModal = false;
        $this->selectedRolId = null;
        $this->selectedRolName = '';

        session()->flash('success', "El rol '{$rolInactivado->nombre_rol}' ha sido inactivado.");
    }

    /**
     * Activa directamente un rol.
     */
    public function activarRol(int $rolId, RolListRepository $listRepository): void
    {
        $rol = $listRepository->findOrFail($rolId);
        $this->authorize('activate', $rol);

        $valoresAnteriores = $rol->toArray();
        $rolActivado = $listRepository->activate($rol);

        BitacoraService::registrar(
            auditable: $rolActivado,
            accion: 'activación de rol',
            valoresAnteriores: $valoresAnteriores,
            valoresNuevos: $rolActivado->toArray()
        );

        session()->flash('success', "El rol '{$rolActivado->nombre_rol}' ha sido activado.");
    }

    public function render(RolListRepository $listRepository)
    {
        $roles = $listRepository->paginate([
            'search' => $this->search,
            'status' => $this->status,
        ], $this->perPage);

        return view('livewire.roles.roles-index', [
            'roles' => $roles,
        ])->layout('layouts.app');
    }
}
