<?php

declare(strict_types=1);

namespace App\Repositories\Rol;

use App\Models\Rol;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RolListRepository
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $search = $filters['search'] ?? null;
        $status = isset($filters['status']) && $filters['status'] !== '' ? (int) $filters['status'] : null;

        return Rol::withCount(['permisos' => function ($q) {
                $q->where('permiso.status', 1)->where('detalle_permiso.status', 1);
            }])
            ->search($search)
            ->byStatus($status)
            ->orderBy('nombre_rol')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findOrFail(int $id): Rol
    {
        return Rol::findOrFail($id);
    }

    public function findOrFailWithPermisos(int $id): Rol
    {
        return Rol::with('permisos')->findOrFail($id);
    }

    public function activate(Rol $rol): Rol
    {
        $rol->update(['status' => 1]);
        return $rol->fresh();
    }

    public function deactivate(Rol $rol): Rol
    {
        $rol->update(['status' => 2]);
        return $rol->fresh();
    }
}
