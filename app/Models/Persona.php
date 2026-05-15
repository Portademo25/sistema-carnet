<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Persona extends Model
{
    use Auditable;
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
    'grupo_sanguineo',
    'status'
];
}
