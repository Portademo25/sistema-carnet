<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $fillable = [
    'tipo_registro',
    'nombre',
    'apellido',
    'cedula',
    'foto',
    'cargo',
    'departamento',
    'edad',
    'representante_nombre',
    'telefono_emergencia',
    'alergias',
    'grupo_sanguineo'
];
}
