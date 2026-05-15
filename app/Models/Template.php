<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    // Laravel buscará la tabla 'templates' automáticamente,
    // pero es mejor asegurar si usas nombres distintos.
    protected $table = 'templates';

    protected $fillable = [
        'nombre',
        'frontal', // ruta de la imagen frontal
        'reverso', // ruta de la imagen trasera
        'tipo',    // 'Institucional' o 'Vacacional'
        'activo' // para saber cuál está seleccionada
    ];
}
