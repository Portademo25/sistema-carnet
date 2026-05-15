<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    // Esto es VITAL porque el nombre de tu tabla no es el estándar
    protected $table = 'permissions_system_tables';

    protected $fillable = ['name', 'slug', 'description'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'permissions_user_system_tables');
    }

    public function roles()
{
    return $this->belongsToMany(Role::class, 'permission_role');
}
}
