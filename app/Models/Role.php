<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // En tu pgAdmin la tabla se llama 'roles', así que esto es opcional pero da seguridad
    protected $table = 'roles';

    protected $fillable = ['name', 'description'];

    /**
     * Relación con los permisos (Muchos a Muchos)
     */
    public function permissions()
    {
        /**
         * Según tu error SQL y pgAdmin:
         * 1. El modelo relacionado es Permission.
         * 2. La tabla intermedia NO es 'permission_role', es 'role_has_permissions'.
         * 3. La llave foránea de este modelo es 'role_id'.
         * 4. La llave foránea del permiso es 'permission_id'.
         */
        return $this->belongsToMany(
            Permission::class,
            'role_has_permissions',
            'role_id',
            'permission_id'
        );
    }

    /**
     * Relación con los usuarios
     */
    public function users()
    {
        return $this->hasMany(User::class, 'rol_id');
    }
}
