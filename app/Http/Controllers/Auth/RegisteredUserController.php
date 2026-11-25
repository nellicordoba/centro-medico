<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Paciente;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Mostrar formulario de registro.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Registrar un nuevo paciente.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'identificacion' => ['required', 'string', 'max:255', 'unique:pacientes,identificacion'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email', 'unique:pacientes,email'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'fecha_nacimiento' => ['nullable', 'date', 'before_or_equal:today'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        DB::transaction(function () use ($request, &$user) {

            // Crear cuenta de acceso
            $user = User::create([
                'name' => $request->name . ' ' . $request->apellido,
                'email' => $request->email,
                'password' => $request->password,
                'rol' => 'paciente',
            ]);

            // Crear perfil del paciente
            Paciente::create([
                'usuario_id' => $user->id,
                'nombre' => $request->name,
                'apellido' => $request->apellido,
                'identificacion' => $request->identificacion,
                'email' => $request->email,
                'telefono' => $request->telefono,
                'fecha_nacimiento' => $request->fecha_nacimiento,
            ]);
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard.paciente');
    }
}
