@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Encabezado con botón de Regresar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <!-- Botón Regresar -->
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light rounded-circle me-3 shadow-sm" title="Volver al Panel">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="fw-bold mb-0">Gestión de Usuarios</h2>
                <p class="text-muted mb-0">Control de accesos y roles del sistema.</p>
            </div>
        </div>

        <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary shadow-sm" style="border-radius: 12px;">
            <i class="fas fa-user-plus me-2"></i> Nuevo Usuario
        </a>
    </div>

    @if (session('status'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Usuario</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="user-avatar me-3" style="width: 40px; height: 40px; background: #4361ee; color: white; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-weight: bold;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="fw-semibold">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @foreach($user->roles as $role)
                                <span class="role-badge">{{ $role->name }}</span>
                            @endforeach
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.usuarios.edit', $user) }}" class="btn btn-sm btn-light text-primary me-1" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.usuarios.destroy', $user) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('¿Eliminar usuario?')" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
