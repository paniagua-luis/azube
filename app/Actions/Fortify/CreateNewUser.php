<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    public function create(array $input): User
    {
        Validator::make($input, [
            'NombreUsuario' => ['required', 'string', 'max:255', 'unique:usuarios,NombreUsuario'],
            'Email'         => ['required', 'string', 'email', 'max:255', 'unique:usuarios,Email'],
            'password'      => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'NombreUsuario.required' => 'El nombre de usuario es obligatorio.',
            'NombreUsuario.max'      => 'El nombre no puede tener más de 255 caracteres.',
            'NombreUsuario.unique'   => 'Este nombre de usuario ya está en uso.',
            'Email.required'         => 'El correo electrónico es obligatorio.',
            'Email.email'            => 'Ingresa un correo electrónico válido.',
            'Email.unique'           => 'Este correo ya está registrado.',
            'password.required'      => 'La contraseña es obligatoria.',
            'password.min'           => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed'     => 'Las contraseñas no coinciden.',
        ])->validate();

        return User::create([
            'NombreUsuario' => $input['NombreUsuario'],
            'Email'         => $input['Email'],
            'PasswordHash'  => Hash::make($input['password']),
            'Activo'        => 1,
        ]);
    }
}
