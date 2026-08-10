<?php

declare(strict_types=1);

namespace App\Livewire\Bitacora;

use App\Models\Bitacora;
use App\Repositories\Bitacora\BitacoraListRepository;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class BitacoraIndex extends Component
{
    use WithPagination;
    use AuthorizesRequests;

    public string $search = '';
    public string $usuarioId = '';
    public string $accion = '';
    public string $auditableTipo = '';
    public string $fechaDesde = '';
    public string $fechaHasta = '';
    public int $perPage = 15;

    protected $queryString = [
        'search' => ['except' => ''],
        'usuarioId' => ['except' => ''],
        'accion' => ['except' => ''],
        'auditableTipo' => ['except' => ''],
        'fechaDesde' => ['except' => ''],
        'fechaHasta' => ['except' => ''],
        'perPage' => ['except' => 15],
    ];

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingUsuarioId(): void
    {
        $this->resetPage();
    }

    public function updatingAccion(): void
    {
        $this->resetPage();
    }

    public function updatingAuditableTipo(): void
    {
        $this->resetPage();
    }

    public function updatingFechaDesde(): void
    {
        $this->resetPage();
    }

    public function updatingFechaHasta(): void
    {
        $this->resetPage();
    }

    public function mount(): void
    {
        $this->authorize('viewAny', Bitacora::class);
    }

    public function render(BitacoraListRepository $listRepository)
    {
        $bitacoras = $listRepository->paginate([
            'search' => $this->search,
            'usuario_id' => $this->usuarioId,
            'accion' => $this->accion,
            'auditable_tipo' => $this->auditableTipo,
            'fecha_desde' => $this->fechaDesde,
            'fecha_hasta' => $this->fechaHasta,
        ], $this->perPage);

        $usuarios = $listRepository->getUsersForFilter();
        $acciones = $listRepository->getDistinctAcciones();

        return view('livewire.bitacora.bitacora-index', [
            'bitacoras' => $bitacoras,
            'usuarios' => $usuarios,
            'acciones' => $acciones,
        ])->layout('layouts.app');
    }
}
