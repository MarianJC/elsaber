<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;
use App\Models\Categoria;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Exports\UsuariosExport;
use Maatwebsite\Excel\Facades\Excel;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $usuarios = User::orderBy('id', 'desc')->get();

        if ($request->has('export') && $request->export == 'excel') {
            return Excel::download(new UsuariosExport, 'usuarios.xlsx');
        }

        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function edit(User $usuario)
    {
        $roles = \Spatie\Permission\Models\Role::all();
        return view('admin.usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required'
        ]);

        $usuario->update($request->only('name', 'email'));
        $usuario->syncRoles([$request->role]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Mostrar catálogo de libros.
     *
     * @return \Illuminate\View\View
     */
    public function catalogo()
    {
        $ultimos = Libro::latest()->take(10)->get();
        $populares = Libro::withCount('prestamos')->orderBy('prestamos_count', 'desc')->take(10)->get();
        $categorias = Categoria::with('libros')->get();

        return view('usuario.catalogo', compact('ultimos', 'populares', 'categorias'));
    }

    public function catalogoFiltrado(Request $request)
    {
        $query = Libro::query();

        // Filtrar por búsqueda de nombre
        if ($request->filled('search')) {
            $query->where('titulo', 'like', '%' . $request->search . '%');
        }

        // Filtrar por categorías (checkbox)
        if ($request->filled('categorias')) {
            $query->whereHas('categorias', function ($q) use ($request) {
                $q->whereIn('categorias.id', $request->categorias);
            });
        }

        $libros = $query->get(); // Libros filtrados
        $categorias = Categoria::all(); // Para los checkboxes

        return view('usuario.categorias', compact('libros', 'categorias'));
    }

    /**
     * Mostrar detalle de un libro.
     *
     * @param \App\Models\Libro $libro
     * @return \Illuminate\View\View
     */
    public function detalle(Libro $libro)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $ejemplaresDisponibles = $libro->ejemplares()
            ->where('estado', 'disponible')
            ->count();

        return view('usuario.detalle', compact('libro', 'user', 'ejemplaresDisponibles'));
    }

    /**
     * Mostrar préstamos del usuario.
     *
     * @return \Illuminate\View\View
     */
    public function prestamos()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        /** @var \Illuminate\Database\Eloquent\Collection|\App\Models\Prestamo[] $prestamos */
        $prestamos = $user->prestamos()->with('libro', 'ejemplar')->get();

        return view('usuario.prestamos', compact('prestamos'));
    }

    /**
     * Mostrar reservas (solicitudes pendientes) del usuario.
     *
     * @return \Illuminate\View\View
     */
    public function reservas()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        /** @var \Illuminate\Database\Eloquent\Collection|\App\Models\Solicitud[] $reservas */
        $reservas = $user->solicitudes()
            ->with('libro', 'ejemplar')
            ->where('estado', 'pendiente')
            ->get();

        return view('usuario.reservas', compact('reservas'));
    }

    /**
     * Mostrar la cuenta del usuario.
     *
     * @return \Illuminate\View\View
     */
    public function cuenta()
    {
        return view('usuario.cuenta');
    }

    /**
     * Cambiar usuario a Premium.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */

    public function cambiarPremium(Request $request)
    {
        $user = Auth::user();

        // Reemplaza todos los roles actuales por 'premium'
        $user->syncRoles(['premium']);

        // Mensaje para el toast
        session()->flash('toast_success', '¡Ahora eres usuario Premium!');

        return redirect()->route('usuario.cuenta');
    }
    public function mostrarPagoPremium()
    {
        return view('usuario.premium'); // tu vista Blade con el formulario
    }
}
