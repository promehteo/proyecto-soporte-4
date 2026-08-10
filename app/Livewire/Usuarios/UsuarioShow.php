<?php

declare(strict_types=1);

namespace App\Livewire\Usuarios;

use App\Models\User;
use App\Repositories\User\UserListRepository;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class UsuarioShow extends Component
{
    use AuthorizesRequests;

    public User $usuario;

    public function mount(UserListRepository $listRepository, User $usuario): void
    {
        $this->authorize('view', $usuario);
        
        $usuario->load('roles');
        $this->usuario = $usuario;
    }

    public function render()
    {
        return view('livewire.usuarios.usuario-show')->layout('layouts.app');
    }
}
