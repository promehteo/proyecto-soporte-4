<?php

declare(strict_types=1);

namespace App\Repositories\Bitacora;

use App\Models\Bitacora;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class BitacoraListRepository
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $search = $filters['search'] ?? null;
        $usuarioId = isset($filters['usuario_id']) && $filters['usuario_id'] !== '' ? (int) $filters['usuario_id'] : null;
        $accion = $filters['accion'] ?? null;
        $modulo = $filters['auditable_tipo'] ?? null;
        $fechaDesde = $filters['fecha_desde'] ?? null;
        $fechaHasta = $filters['fecha_hasta'] ?? null;

        return Bitacora::with('usuario')
            ->search($search)
            ->byUsuario($usuarioId)
            ->byAccion($accion)
            ->byModulo($modulo)
            ->byFechaDesde($fechaDesde)
            ->byFechaHasta($fechaHasta)
            ->orderByDesc('fecha_bitacora')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getUsersForFilter(): Collection
    {
        return User::orderBy('nombre')->get();
    }

    public function getDistinctAcciones(): Collection
    {
        return Bitacora::distinct()
            ->orderBy('accion_bitacora')
            ->pluck('accion_bitacora')
            ->filter()
            ->values();
    }
}
