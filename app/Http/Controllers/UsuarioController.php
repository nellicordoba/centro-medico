<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UsuarioController extends Controller
{
    // Mostrar los recepcionistas registrados.
    public function index()
    {
        $usuarios = User::where('rol', 'recepcionista')
            ->orderBy('name')
            ->get();

        return view('usuarios.index', compact('usuarios'));
    }

    // Mostrar formulario para registrar un recepcionista.
    public function create()
    {
        return view('usuarios.create');
    }

    // Guardar el nuevo recepcionista.
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener mínimo 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'rol' => 'recepcionista',
        ]);

        return redirect()->route('usuarios.index')
            ->with('success', 'Recepcionista registrado correctamente.');
    }
}