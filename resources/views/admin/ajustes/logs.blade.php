@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">
                <i class="fas fa-clipboard-list text-primary me-2"></i>Bitácora de Auditoría
            </h2>
            <p class="text-muted small mb-0">Seguimiento detallado de transacciones en la base de datos.</p>
        </div>
        <a href="{{ route('admin.ajustes.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Volver a Configuración
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th class="ps-4">Usuario / IP</th>
                        <th>Operación</th>
                        <th>Tabla</th>
                        <th>ID Reg.</th>
                        <th>Cambios Realizados (JSON)</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold d-block">{{ $log->usuario_nombre }}</span>
                            <code class="text-muted small">{{ $log->ip_address }}</code>
                        </td>
                        <td>
                            @php
                                $color = [
                                    'INSERT' => 'success',
                                    'UPDATE' => 'warning',
                                    'DELETE' => 'danger'
                                ][$log->accion] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }} rounded-pill px-3" style="font-size: 0.7rem;">
                                {{ $log->accion }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ strtoupper($log->tabla) }}</span>
                        </td>
                        <td class="text-center fw-bold">{{ $log->registro_id }}</td>
                        <td style="max-width: 400px;">
                            @if($log->valores_antiguos)
                                <div class="mb-1">
                                    <small class="text-danger fw-bold">ANTERIOR:</small>
                                    <pre class="bg-light p-1 small mb-0 border-start border-danger border-3" style="font-size: 0.65rem; white-space: pre-wrap;">{{ $log->valores_antiguos }}</pre>
                                </div>
                            @endif
                            @if($log->valores_nuevos)
                                <div>
                                    <small class="text-success fw-bold">NUEVO:</small>
                                    <pre class="bg-light p-1 small mb-0 border-start border-success border-3" style="font-size: 0.65rem; white-space: pre-wrap;">{{ $log->valores_nuevos }}</pre>
                                </div>
                            @endif
                        </td>
                        <td class="small">
                            {{ $log->created_at->format('d/m/Y') }}<br>
                            <span class="text-muted">{{ $log->created_at->format('h:i:s A') }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-folder-open fa-3x mb-3 d-block"></i>
                            No hay registros de auditoría todavía.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $logs->links() }}
    </div>
</div>

<style>
    pre { border-radius: 4px; color: #444; }
    .table thead th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; }
    .badge { letter-spacing: 0.5px; }
</style>
@endsection
