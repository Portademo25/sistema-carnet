<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditoriaLog extends Model
{
    // app/Models/AuditoriaLog.php
protected $fillable = [
    'user_id',
    'usuario_nombre',
    'accion',
    'tabla',
    'registro_id',
    'valores_antiguos',
    'valores_nuevos',
    'ip_address'
];
}
