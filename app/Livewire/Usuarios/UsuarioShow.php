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

    public function mount(int $usuario, UserListRepository $listRepository): void
    {
        $usuarioModel = $listRepository->findOrFailWithRoles($usuario);
        
        $this->authorize('view', $usuarioModel);
        
        $this->usuario = $usuarioModel;
    }

    public function render()
    {
        return view('livewire.usuarios.usuario-show')->layout('layouts.app');
    }
}
