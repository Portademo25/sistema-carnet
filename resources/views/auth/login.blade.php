@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="col-md-5">
            <div class="text-center mb-4">
                <div class="bg-primary d-inline-block p-3 rounded-circle shadow-sm mb-3">
                    <i class="fas fa-id-card fa-2x text-white"></i>
                </div>
                <h3 class="fw-bold">Bienvenido</h3>
                <p class="text-muted">Ingresa tus credenciales para acceder al sistema</p>
            </div>

            <div class="card border-0 shadow-lg" style="border-radius: 25px;">
                <div class="card-body p-5">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase text-muted">Correo Electrónico</label>
                            <div class="input-group border rounded-pill px-3 py-1">
                                <span class="input-group-text bg-transparent border-0"><i class="fas fa-envelope text-primary"></i></span>
                                <input id="email" type="email" class="form-control bg-transparent border-0 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="admin@ejemplo.com">
                            </div>
                            @error('email')
                                <span class="text-danger small ms-3">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase text-muted">Contraseña</label>
                            <div class="input-group border rounded-pill px-3 py-1">
                                <span class="input-group-text bg-transparent border-0"><i class="fas fa-lock text-primary"></i></span>
                                <input id="password" type="password" class="form-control bg-transparent border-0 @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
                            </div>
                            @error('password')
                                <span class="text-danger small ms-3">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small" for="remember">Recuérdame</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a class="small text-decoration-none" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                            @endif
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary rounded-pill py-2 fw-bold shadow-sm">
                                <i class="fas fa-sign-in-alt me-2"></i> Iniciar Sesión
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
