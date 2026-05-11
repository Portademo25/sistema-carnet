<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('Administrador')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('Operador')) {
            return redirect()->route('operador.dashboard');
        }

        if ($user->hasRole('Auditor')) {
            return redirect()->route('auditor.dashboard');
        }

        // Si no tiene un rol específico pero está logueado
        return view('home');
    }
}
