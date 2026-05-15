@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold"><i class="fas fa-table text-info me-2"></i>Auditoría de Tablas</h2>
            <p class="text-muted">Análisis métrico de integridad por entidad de datos</p>
        </div>
        <a href="{{ route('auditor.dashboard') }}" class="btn btn-outline-secondary rounded-pill">
            <i class="fas fa-arrow-left me-1"></i> Volver
        </a>
    </div>

    <div class="row">
        @forelse($tablasStats as $stat)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="bg-info bg-opacity-10 text-info p-3 rounded-3">
                            <i class="fas fa-database fa-lg"></i>
                        </div>
                        <span class="badge bg-dark rounded-pill">{{ $stat->total_cambios }} movimientos</span>
                    </div>

                    <h5 class="fw-bold text-uppercase mb-1">{{ $stat->tabla }}</h5>
                    <p class="text-muted small mb-4">Último cambio: {{ \Carbon\Carbon::parse($stat->ultima_modificacion)->diffForHumans() }}</p>

                    <div class="row text-center g-2">
                        <div class="col-4">
                            <div class="p-2 border rounded-3 bg-light">
                                <div class="text-success small fw-bold">INS</div>
                                <div class="h6 mb-0">{{ $stat->inserts }}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 border rounded-3 bg-light">
                                <div class="text-primary small fw-bold">UPD</div>
                                <div class="h6 mb-0">{{ $stat->updates }}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 border rounded-3 bg-light">
                                <div class="text-danger small fw-bold">DEL</div>
                                <div class="h6 mb-0">{{ $stat->deletes }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="progress" style="height: 6px;">
                            @php
                                $total = $stat->total_cambios > 0 ? $stat->total_cambios : 1;
                                $pIns = ($stat->inserts / $total) * 100;
                                $pUpd = ($stat->updates / $total) * 100;
                                $pDel = ($stat->deletes / $total) * 100;
                            @endphp
                            <div class="progress-bar bg-success" style="width: {{ $pIns }}%"></div>
                            <div class="progress-bar bg-primary" style="width: {{ $pUpd }}%"></div>
                            <div class="progress-bar bg-danger" style="width: {{ $pDel }}%"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-2 small text-muted">
                            <span>Distribución de actividad</span>
                            <span>{{ number_format($pUpd, 0) }}% UPD</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <img src="https://illustrations.popsy.co/gray/data-analysis.svg" style="width: 200px;" class="mb-4">
            <h4 class="text-muted">No hay datos de auditoría suficientes</h4>
        </div>
        @endforelse
    </div>
</div>
@endsection
