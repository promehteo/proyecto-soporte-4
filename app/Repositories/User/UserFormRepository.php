<?php

declare(strict_types=1);

namespace App\Repositories\User;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserFormRepository
{
    public function create(array $data): User
    {
        return User::create([
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'cedula' => $data['cedula'] ?? null,
            'email' => $data['email'],
            'password' => $data['password'],
            'status' => 1,
        ]);
    }

    public function update(User $user, array $data): User
    {
        $updateData = [
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'cedula' => $data['cedula'] ?? null,
            'email' => $data['email'],
        ];

        if (isset($data['password'])) {
            $updateData['password'] = $data['password'];
        }

        $user->update($updateData);
        return $user->fresh();
    }

}
