<?php

declare(strict_types=1);

namespace App\Livewire\Bitacora;

use App\Models\Bitacora;
use App\Repositories\Bitacora\BitacoraDetailRepository;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class BitacoraShow extends Component
{
    use AuthorizesRequests;

    public Bitacora $bitacora;

    public function mount(BitacoraDetailRepository $detailRepository, Bitacora $bitacora): void
    {
        $this->authorize('view', $bitacora);

        $this->bitacora = $detailRepository->findDetailById($bitacora->id_bitacora) ?? $bitacora;
    }

    public function render()
    {
        return view('livewire.bitacora.bitacora-show')->layout('layouts.app');
    }
}
