<?php

namespace App\Traits;

use App\Models\AuditoriaLog;
use Illuminate\Support\Facades\Auth;

trait Auditable // El nombre debe ser EXACTO al del archivo
{
    public static function bootAuditable()
{
    static::created(function ($model) {
        $model->registrarAuditoria('INSERT');
    });

    static::updated(function ($model) {
        $model->registrarAuditoria('UPDATE');
    });

    static::deleted(function ($model) {
        $model->registrarAuditoria('DELETE');
    });
}

    public function registrarAuditoria($accion)
    {
        AuditoriaLog::create([
            'user_id' => Auth::check() ? Auth::id() : null,
            'usuario_nombre'  => Auth::user()->name ?? 'Sistema',
            'accion'          => $accion,
            'tabla'           => $this->getTable(),
            'registro_id'     => $this->id,
            'valores_antiguos' => $accion === 'INSERT' ? null : json_encode($this->getOriginal()),
            'valores_nuevos'   => $accion === 'DELETE' ? null : json_encode($this->getAttributes()),
            'ip_address'      => request()->ip(),
        ]);
    }
}
