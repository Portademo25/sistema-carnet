@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold"><i class="fas fa-stream text-primary me-2"></i>Visor de Logs</h2>
            <p class="text-muted">Trazabilidad completa de movimientos en la Base de Datos</p>
        </div>
        <a href="{{ route('auditor.dashboard') }}" class="btn btn-outline-secondary rounded-pill">
            <i class="fas fa-arrow-left me-1"></i> Volver al Panel
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="small text-uppercase fw-bold text-muted">
                            <th class="ps-4">ID</th>
                            <th>Usuario</th>
                            <th>Acción</th>
                            <th>Tabla</th>
                            <th>Registro ID</th>
                            <th>Fecha</th>
                            <th class="text-end pe-4">Detalles</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td class="ps-4 text-muted">#{{ $log->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; font-size: 0.8rem;">
                                        {{ substr($log->usuario_nombre, 0, 1) }}
                                    </div>
                                    <strong>{{ $log->usuario_nombre }}</strong>
                                </div>
                            </td>
                            <td>
                                @php
                                    $color = match($log->accion) {
                                        'INSERT' => 'success',
                                        'UPDATE' => 'primary',
                                        'DELETE' => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $color }}-subtle text-{{ $color }} border border-{{ $color }} border-opacity-25">
                                    {{ $log->accion }}
                                </span>
                            </td>
                            <td><span class="badge bg-dark text-white">{{ $log->tabla }}</span></td>
                            <td><code>ID: {{ $log->registro_id }}</code></td>
                            <td class="small text-muted">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-light rounded-pill border" data-bs-toggle="collapse" data-bs-target="#details-{{ $log->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <tr class="collapse bg-light" id="details-{{ $log->id }}">
                            <td colspan="7" class="p-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="fw-bold small text-uppercase">Valores Anteriores</h6>
                                        <pre class="bg-white p-2 border rounded small" style="max-height: 150px;">{{ $log->valores_antiguos ?? 'N/A' }}</pre>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="fw-bold small text-uppercase">Valores Nuevos</h6>
                                        <pre class="bg-white p-2 border rounded small" style="max-height: 150px;">{{ $log->valores_nuevos ?? 'N/A' }}</pre>
                                    </div>
                                </div>
                                <div class="mt-2 small text-muted">
                                    <i class="fas fa-network-wired me-1"></i> Dirección IP: {{ $log->ip_address }}
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-history fa-3x mb-3 opacity-25"></i>
                                <p>No se han encontrado registros de auditoría.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $logs->links() }}
    </div>
</div>
@endsection
