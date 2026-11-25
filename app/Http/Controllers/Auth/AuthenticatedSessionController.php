<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $usuario = Auth::user();

        if ($usuario->rol === 'administrador') {
            return redirect()->route('dashboard');
        }

        if ($usuario->rol === 'medico') {
            return redirect()->route('dashboard.medico');
        }

        if ($usuario->rol === 'paciente') {
            return redirect()->route('dashboard.paciente');
        }

        if ($usuario->rol === 'recepcionista') {
            return redirect()->route('dashboard.recepcionista');
        }

        Auth::logout();

        return redirect()->route('login')
            ->withErrors(['email' => 'Tu cuenta no tiene un rol autorizado.']);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}