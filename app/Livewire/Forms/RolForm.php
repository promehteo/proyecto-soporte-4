<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\Rol;
use Livewire\Form;

class RolForm extends Form
{
    public ?Rol $rol = null;

    public string $nombre_rol = '';
    public string $clave_rol = '';

    /**
     * Llena el Form Object con los datos de un rol existente.
     */
    public function setRol(Rol $rol): void
    {
        $this->rol = $rol;
        $this->nombre_rol = $rol->nombre_rol;
        $this->clave_rol = $rol->clave_rol;
    }

    public function rules(): array
    {
        $rolId = $this->rol?->id_rol;

        return [
            'nombre_rol' => ['required', 'string', 'max:100'],
            'clave_rol' => [
                'required', 
                'string', 
                'max:120', 
                "unique:rol,clave_rol,{$rolId},id_rol", 
                'regex:/^[a-z0-9._-]+$/'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_rol.required' => 'El nombre del rol es obligatorio.',
            'nombre_rol.max' => 'El nombre del rol no debe exceder 100 caracteres.',
            'clave_rol.required' => 'La clave del rol es obligatoria.',
            'clave_rol.unique' => 'La clave ya se encuentra registrada.',
            'clave_rol.regex' => 'La clave solo puede contener letras minúsculas, números, puntos, guiones y guiones bajos.',
        ];
    }
}
