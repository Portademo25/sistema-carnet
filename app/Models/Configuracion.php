<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $fillable = [
    'nombre',
    'frontal',
    'reverso',
    'activo' // Asegúrate de agregar este
];
}
