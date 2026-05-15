@extends('layouts.app')

@section('content')
<div class="container py-4">
    <form action="{{ route('admin.permisos.update_all') }}" method="POST" id="form-permisos">
        @csrf
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0"><i class="fas fa-shield-alt text-primary me-2"></i>Matriz de Permisos por Rol</h2>
            <div>
                <a href="{{ route('admin.ajustes.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill me-2">
                    <i class="fas fa-arrow-left me-1"></i> Volver
                </a>
                <button type="button" onclick="confirmarGuardado()" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm">
                    <i class="fas fa-save me-1"></i> Guardar Cambios en Roles
                </button>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4">Rol del Sistema</th>
                            @foreach($permisos as $permiso)
                                <th class="text-center small">{{ $permiso->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        {{-- IMPORTANTE: Cambiamos la iteración de $usuarios a $roles --}}
                        @foreach($roles as $role)
                        <tr class="user-row">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 38px; height: 38px; font-weight: bold;">
                                        {{ strtoupper(substr($role->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="fw-bold d-block text-dark">{{ $role->name }}</span>
                                        <small class="text-muted">Afecta a todos los {{ strtolower($role->name) }}s</small>
                                    </div>
                                </div>
                            </td>

                            @foreach($permisos as $permiso)
                            <td class="text-center">
                                <div class="form-check form-switch d-inline-block">
                                    {{-- Ahora enviamos el ID del ROL --}}
                                    <input class="form-check-input permission-switch"
                                           type="checkbox"
                                           name="roles[{{ $role->id }}][]"
                                           value="{{ $permiso->id }}"
                                           {{ $role->permissions->contains($permiso->id) ? 'checked' : '' }}>
                                </div>
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>

<script>
function confirmarGuardado() {
    if(confirm('¿Confirmas que deseas modificar los permisos de estos roles? Los cambios afectarán a todos los usuarios vinculados.')) {
        document.getElementById('form-permisos').submit();
    }
}
</script>
@endsection
