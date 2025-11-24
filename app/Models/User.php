<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name', 
        'firstname', 
        'lastname', 
        'email', 
        'password', 
        'tipo', 
        'telefono', 
        'direccion', 
        'fecha_nacimiento', 
        'edad', 
        'tipo_doc',
        'ci', 
        'exp', 
        'genero', 
        'telefono', 
        'nacionalidad', 
        'descrip_nac',
        'jubilado',
        'aporta_afp',
        'afp_aporte',
        'nua_cua',
        'discapacidad',
        'desc_discapacidad',
        'tutor_discapcidad'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function contratos()
    {
        return $this->hasMany(\App\Models\Contrato::class, 'user_id');
    }
}
