<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    /**
     * Listar y buscar usuarios.
     */
    public function index(Request $request): View
    {
        // Obtener el texto ingresado en el buscador.
        $buscar = $request->input('buscar', '');

        // Buscar usuarios por nombre o correo electrónico.
        $usuarios = User::query()
            ->where(function ($consulta) use ($buscar) {
                $consulta->where('name', 'like', "%{$buscar}%")
                    ->orWhere('email', 'like', "%{$buscar}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        // Enviar los usuarios a la vista del listado.
        return view('admin.usuarios.index', compact('usuarios'));
    }

    /**
     * Mostrar formulario de registro.
     * Laboratorio 13: Método create.
     */
    public function create(): View
    {
        return view('admin.usuarios.create');
    }

    /**
     * Guardar un nuevo usuario.
     * Laboratorio 13: Método store y validación.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validar los datos recibidos del formulario.
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed', // CORRECCIÓN: Requiere confirmación de contraseña
            ],
            'telefono' => [
                'nullable',
                'digits:9', // CORRECCIÓN: Valida que sean exactamente 9 números y nada de letras
            ],
            'rol' => [
                'required',
                Rule::in(['Administrador', 'Cliente']),
            ],
        ]);

        // Crear el usuario utilizando Eloquent.
        // El modelo User debe tener configurado el cast
        // 'password' => 'hashed'.
        $usuario = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => $datos['password'],
        ]);

        // Guardar los datos adicionales.
        $usuario->telefono = $datos['telefono'] ?? null;
        $usuario->estado = 'activo';
        $usuario->save();

        // Asignar el rol utilizando Spatie Permission.
        $usuario->assignRole($datos['rol']);

        // Regresar al listado.
        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    /**
     * Mostrar información del usuario.
     * Laboratorio 13: Método show.
     */
    public function show(User $usuario): View
    {
        return view('admin.usuarios.show', compact('usuario'));
    }

    /**
     * Mostrar formulario de edición.
     * Laboratorio 13: Método edit.
     */
    public function edit(User $usuario): View
    {
        return view('admin.usuarios.edit', compact('usuario'));
    }

    /**
     * Actualizar información del usuario.
     * Laboratorio 13: Método update.
     */
    public function update(
        Request $request,
        User $usuario
    ): RedirectResponse {

        // Validar datos actualizados.
        $datos = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',

                // Ignorar el correo del usuario editado
                // para no generar una validación duplicada.
                Rule::unique('users', 'email')
                    ->ignore($usuario->id),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed', // CORRECCIÓN: Requiere confirmación si se cambia
            ],

            'telefono' => [
                'nullable',
                'digits:9', // CORRECCIÓN: Valida que sean exactamente 9 números y nada de letras
            ],

            'rol' => [
                'required',
                Rule::in(['Administrador', 'Cliente']),
            ],
        ]);

        // Evitar que el administrador se quite
        // a sí mismo el rol de Administrador.
        if (
            $usuario->id === $request->user()->id
            && $datos['rol'] !== 'Administrador'
        ) {
            return back()
                ->withErrors([
                    'rol' => 'No puedes quitarte tu propio rol de Administrador.',
                ])
                ->withInput();
        }

        // Actualizar los datos personales.
        $usuario->name = $datos['name'];
        $usuario->email = $datos['email'];
        $usuario->telefono = $datos['telefono'] ?? null;

        // Actualizar la contraseña solo si se ingresó una nueva.
        if (!empty($datos['password'])) {
            $usuario->password = $datos['password'];
        }

        // Guardar los cambios en la base de datos.
        $usuario->save();

        // Actualizar el rol utilizando Spatie.
        $usuario->syncRoles([$datos['rol']]);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Desactivar usuario sin eliminarlo.
     *
     * Se conserva el registro en MySQL.
     * Solo se actualiza el campo estado.
     */
    public function destroy(
        Request $request,
        User $usuario
    ): RedirectResponse {

        // Impedir que el administrador desactive
        // su propia cuenta.
        if ($usuario->id === $request->user()->id) {
            return back()
                ->withErrors([
                    'usuario' => 'No puedes desactivar tu propia cuenta.',
                ]);
        }

        // Comprobar si el usuario ya está inactivo.
        if ($usuario->estado === 'inactivo') {
            return redirect()
                ->route('admin.usuarios.index')
                ->with('error', 'El usuario ya se encuentra inactivo.');
        }

        // Desactivar sin eliminar datos.
        $usuario->estado = 'inactivo';
        $usuario->save();

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario desactivado correctamente.');
    }

    /**
     * Reactivar un usuario desactivado.
     *
     * Método adicional para recuperar cuentas
     * sin crear nuevos registros.
     */
    public function activar(User $usuario): RedirectResponse
    {
        // Comprobar si ya se encuentra activo.
        if ($usuario->estado === 'activo') {
            return redirect()
                ->route('admin.usuarios.index')
                ->with('success', 'El usuario ya se encuentra activo.');
        }

        // Reactivar la cuenta.
        $usuario->estado = 'activo';
        $usuario->save();

        // Regresar al listado con mensaje de confirmación.
        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario reactivado correctamente.');
    }
}
