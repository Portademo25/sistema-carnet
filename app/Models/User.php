<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Traits\Auditable;


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, Auditable;

    /**
     * Atributos que se pueden asignar de forma masiva.
     * Esto permite que User::create() funcione correctamente.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Atributos que deben ocultarse en las exportaciones JSON.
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


    public function permissions()
{
    return $this->belongsToMany(
        Permission::class,
        'permissions_user_system_tables', // Tabla intermedia
        'user_id',
        'permission_id'
    );
}


public function rol()
{
    // Relación Muchos a Uno (Muchos usuarios tienen un mismo Rol)
    return $this->belongsTo(\Spatie\Permission\Models\Role::class, 'rol_id');
}
}
