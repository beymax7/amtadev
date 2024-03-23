<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\Usuario;
use App\Models\Usuario_Rol;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): Usuario_Rol
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();


        $user = Usuario::create([
            'nombre' => null,
            'ap_paterno' => null,
            'ap_materno' => null,
            'ci' => null,
            'complemento' => null,
            'nacimiento' => null,
            'celular' => null,
            'genero' => null,
            'profesion' => null
        ]);
        $usuario = Usuario_Rol::create([
            'usuario' =>  $input['name'],
            'password' => Hash::make($input['password']),
            'cargo' => null,
            'registro' => null,
            'estado' => true,
            'usuarios_id' => $user->id,
            'roles_id' => null,
            'institucions_id' => null,
        ]);


        return $usuario;
    }
}
