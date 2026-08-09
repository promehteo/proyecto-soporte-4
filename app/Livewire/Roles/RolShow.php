<?php

declare(strict_types=1);

namespace App\Livewire\Roles;

use App\Models\Rol;
use App\Repositories\Rol\RolListRepository;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class RolShow extends Component
{
    use AuthorizesRequests;

    public Rol $rol;

    public function mount(int $rol, RolListRepository $listRepository): void
    {
        $rolModel = $listRepository->findOrFailWithPermisos($rol);
        
        $this->authorize('view', $rolModel);
        
        $this->rol = $rolModel;
    }

    public function render()
    {
        return view('livewire.roles.rol-show')->layout('layouts.app');
    }
}
