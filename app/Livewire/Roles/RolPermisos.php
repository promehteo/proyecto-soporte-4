<?php

declare(strict_types=1);

namespace App\Livewire\Roles;

use App\Enums\Permission;
use App\Models\Rol;
use App\Repositories\Rol\RolFormRepository;
use App\Repositories\Rol\RolListRepository;
use App\Services\BitacoraService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class RolPermisos extends Component
{
    use AuthorizesRequests;

    public Rol $rol;
    public array $permisosSeleccionados = [];

    public function mount(int $rol, RolListRepository $listRepository, RolFormRepository $formRepository): void
    {
        $rolModel = $listRepository->findOrFail($rol);
        
        $this->authorize('assignPermissions', $rolModel);
        
        $this->rol = $rolModel;

        $this->permisosSeleccionados = $formRepository->getAssignedPermisoIds($rolModel->id_rol);
    }

    /**
     * Comprueba si todos los permisos de un módulo están seleccionados.
     */
    public function moduloMarcado(array $ids): bool
    {
        return count($ids) > 0 && empty(array_diff($ids, $this->permisosSeleccionados));
    }

    /**
     * Alterna la selección de todos los permisos de un módulo.
     */
    public function toggleModulo(array $ids, bool $checked): void
    {
        if ($checked) {
            $this->permisosSeleccionados = array_unique(array_merge($this->permisosSeleccionados, $ids));
        } else {
            $this->permisosSeleccionados = array_values(array_diff($this->permisosSeleccionados, $ids));
        }
    }

    /**
     * Guarda la sincronización de permisos para el rol.
     */
    public function save(RolFormRepository $formRepository)
    {
        $this->authorize('assignPermissions', $this->rol);

        $validClaves = array_map(fn($case) => $case->value, Permission::cases());
        
        // La consulta de Permiso se realiza a través de un método encapsulado en el repositorio
        $permisoIdsValidos = $formRepository->getActivePermisoIdsByKeys($validClaves);

        $permisosAAsignar = array_intersect(array_map('intval', $this->permisosSeleccionados), $permisoIdsValidos);

        // Obtener estado anterior para bitácora
        $permisosActuales = $formRepository->getAssignedPermissionClaves($this->rol);

        // Obtener estado nuevo para bitácora
        $nuevosPermisosMapeados = $formRepository->getPermissionClavesByIds($permisosAAsignar);

        // Registrar en bitácora usando el servicio estándar
        BitacoraService::registrar(
            auditable: $this->rol,
            accion: 'Actualización de permisos',
            valoresAnteriores: $permisosActuales,
            valoresNuevos: $nuevosPermisosMapeados
        );

        // Sincronizar en DB a través del repositorio
        $formRepository->syncPermisos($this->rol, $permisosAAsignar);

        session()->flash('success', "Permisos del rol '{$this->rol->nombre_rol}' actualizados correctamente.");

        return $this->redirectRoute('roles.index', navigate: true);
    }

    public function render(RolFormRepository $formRepository)
    {
        $permisosAgrupados = $formRepository->getActivePermisosGroupedByModulo();

        return view('livewire.roles.rol-permisos', [
            'permisosAgrupados' => $permisosAgrupados,
        ])->layout('layouts.app');
    }
}
