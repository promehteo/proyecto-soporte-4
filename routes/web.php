<?php

use App\Livewire\Usuarios\UsuariosIndex;
use App\Livewire\Usuarios\UserForm;
use App\Livewire\Usuarios\UsuarioRoles;
use App\Livewire\Usuarios\UsuarioShow;
use App\Livewire\Roles\RolesIndex;
use App\Livewire\Roles\RolForm;
use App\Livewire\Roles\RolPermisos;
use App\Livewire\Roles\RolShow;
use App\Livewire\Bitacora\BitacoraIndex;
use App\Livewire\Bitacora\BitacoraShow;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::middleware(['auth'])->group(function () {
    Route::get('usuarios', UsuariosIndex::class)->name('usuarios.index');
    Route::get('usuarios/crear', UserForm::class)->name('usuarios.create');
    Route::get('usuarios/{usuario}', UsuarioShow::class)->name('usuarios.show');
    Route::get('usuarios/{usuario}/editar', UserForm::class)->name('usuarios.edit');
    Route::get('usuarios/{usuario}/roles', UsuarioRoles::class)->name('usuarios.roles');

    Route::get('roles', RolesIndex::class)->name('roles.index');
    Route::get('roles/crear', RolForm::class)->name('roles.create');
    Route::get('roles/{rol}', RolShow::class)->name('roles.show');
    Route::get('roles/{rol}/editar', RolForm::class)->name('roles.edit');
    Route::get('roles/{rol}/permisos', RolPermisos::class)->name('roles.permisos');

    Route::get('bitacora', BitacoraIndex::class)->name('bitacora.index');
    Route::get('bitacora/{bitacora}', BitacoraShow::class)->name('bitacora.show');
});

require __DIR__.'/auth.php';
