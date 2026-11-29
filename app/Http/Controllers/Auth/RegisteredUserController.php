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
     * Registrar un nuevo paciente o enlazar uno existente.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'identificacion' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'telefono' => ['nullable', 'string', 'max:20'],
            'fecha_nacimiento' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        // Buscar si ya existe un paciente con esa identificación
        $pacientePorIdentificacion = Paciente::where(
            'identificacion',
            $request->identificacion
        )->first();

        // Buscar si ya existe un paciente con ese correo
        $pacientePorCorreo = Paciente::where(
            'email',
            $request->email
        )->first();

        // Si existe alguno de los datos, ambos deben corresponder
        // al mismo registro de paciente.
        if (
            ($pacientePorIdentificacion && !$pacientePorCorreo) ||
            (!$pacientePorIdentificacion && $pacientePorCorreo) ||
            (
                $pacientePorIdentificacion &&
                $pacientePorCorreo &&
                $pacientePorIdentificacion->id !== $pacientePorCorreo->id
            )
        ) {
            return back()
                ->withErrors([
                    'identificacion' =>
                        'La identificación y el correo no corresponden al mismo paciente registrado.',
                ])
                ->withInput();
        }

        // Si ya tiene una cuenta, no permitir otro registro
        if (
            $pacientePorIdentificacion &&
            $pacientePorIdentificacion->usuario_id !== null
        ) {
            return back()
                ->withErrors([
                    'email' => 'Este paciente ya tiene una cuenta. Puede iniciar sesión.',
                ])
                ->withInput();
        }

        $user = null;

        DB::transaction(function () use ($request, &$user, $pacientePorIdentificacion) {

            // Crear la cuenta de acceso
            $user = User::create([
                'name' => $request->name . ' ' . $request->apellido,
                'email' => $request->email,
                'password' => $request->password,
                'rol' => 'paciente',
            ]);

            if ($pacientePorIdentificacion) {

                // Enlazar la cuenta con el paciente registrado por recepción
                $pacientePorIdentificacion->update([
                    'usuario_id' => $user->id,
                ]);

            } else {

                // Si no existe, crear también el registro del paciente
                Paciente::create([
                    'usuario_id' => $user->id,
                    'nombre' => $request->name,
                    'apellido' => $request->apellido,
                    'identificacion' => $request->identificacion,
                    'email' => $request->email,
                    'telefono' => $request->telefono,
                    'fecha_nacimiento' => $request->fecha_nacimiento,
                ]);
            }
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard.paciente');
    }
}
