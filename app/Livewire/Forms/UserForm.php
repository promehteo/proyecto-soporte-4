<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\User;
use Livewire\Form;

class UserForm extends Form
{
    public ?User $usuario = null;

    public string $nombre = '';
    public string $apellido = '';
    public ?int $cedula = null;
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Establece el usuario y llena las propiedades para edición.
     */
    public function setUser(User $usuario): void
    {
        $this->usuario = $usuario;
        $this->nombre = $usuario->nombre;
        $this->apellido = $usuario->apellido;
        $this->cedula = $usuario->cedula;
        $this->email = $usuario->email;
    }

    public function rules(): array
    {
        $userId = $this->usuario?->id_user;

        $passwordRule = $userId 
            ? ['nullable', 'string', 'min:8', 'confirmed'] 
            : ['required', 'string', 'min:8', 'confirmed'];

        return [
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'cedula' => ['nullable', 'integer', 'digits_between:1,8', "unique:user,cedula,{$userId},id_user"],
            'email' => ['required', 'email', 'max:255', "unique:user,email,{$userId},id_user"],
            'password' => $passwordRule,
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del usuario es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 255 caracteres.',
            'apellido.required' => 'El apellido del usuario es obligatorio.',
            'apellido.max' => 'El apellido no debe superar los 255 caracteres.',
            'cedula.integer' => 'La cédula debe ser un número entero.',
            'cedula.digits_between' => 'La cédula debe tener un máximo de 8 dígitos.',
            'cedula.unique' => 'Esta cédula ya se encuentra registrada.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingrese una dirección de correo válida.',
            'email.unique' => 'El correo electrónico ya se encuentra registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
        ];
    }
}
