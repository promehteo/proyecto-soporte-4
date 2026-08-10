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

    public function mount(RolListRepository $listRepository, Rol $rol): void
    {
        $this->authorize('view', $rol);
        
        $rol->load('permisos');
        $this->rol = $rol;
    }

    public function render()
    {
        return view('livewire.roles.rol-show')->layout('layouts.app');
    }
}
