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

    public function mount(int $bitacora, BitacoraDetailRepository $detailRepository): void
    {
        $bitacoraModel = $detailRepository->findDetailById($bitacora);
        
        if (!$bitacoraModel) {
            abort(404);
        }

        $this->authorize('view', $bitacoraModel);

        $this->bitacora = $bitacoraModel;
    }

    public function render()
    {
        return view('livewire.bitacora.bitacora-show')->layout('layouts.app');
    }
}
