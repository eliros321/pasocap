<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/contratos/createcontrato';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name'                => ['required','string','max:255'],
            'email'               => ['required','string','lowercase','email','max:255','unique:users,email'],
            'password'            => ['required','confirmed','min:8'], // confirmed => requiere password_confirmation

            'firstname'           => ['nullable','string','max:255'],
            'lastname'            => ['nullable','string','max:255'],
            'ci'                  => ['required','string','max:50','unique:users,ci'],
            'direccion'                 => ['nullable','string','max:50'],
            'telefono'            => ['required','string','max:50'],

            
            'descrip_nac'         => ['nullable','string','max:255','required_if:nacionalidad,Ex'],
            'fecha_nacimiento'    => ['nullable','date','before:today'],
            // 'edad' => ['nullable','integer','min:0'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([ 
            'name' => $data['name'], 
            'firstname' => $data['firstname'], 
            'lastname' => $data['lastname'], 
            'nacionalidad' => $data['nacionalidad'], 
            'descrip_nac' => $data['descrip_nac'], 
            'ci' => $data['ci'], 
            'exp' => $data['exp'], 
            'fecha_nacimiento' => $data['fecha_nacimiento'], 
            'edad' => $data['edad'], 
            'genero' => $data['genero'], 
            'tipo' => $data['tipo'], 
            'direccion' => $data['direccion'], 
            'telefono' => $data['telefono'], 
            'email' => $data['email'], 
            'password' => Hash::make($data['password']),
        ]);
    }
}
