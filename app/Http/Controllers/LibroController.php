<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LibrosExport;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $libros = Libro::with('categorias')
        ->orderBy('id', 'desc')
        ->get();

        if ($request->has('export') && $request->export == 'excel') {
            return Excel::download(new LibrosExport, 'libros.xlsx');
        }

        return view('admin.libros.index', compact('libros'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::all();
        return view('admin.libros.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required',
            'autor' => 'required',
            'sinopsis' => 'required',
            'tipo' => 'required|in:fisico,digital',
            'categorias' => 'required|array',
            'portada' => 'required|image'
        ]);

        $data = $request->only('titulo', 'autor', 'sinopsis', 'tipo', 'drive_file_id');

        if ($request->hasFile('portada')) {
            $data['portada'] = $request->file('portada')->store('portadas', 'public');
        }

        $libro = Libro::create($data);
        $libro->categorias()->sync($request->categorias);

        return redirect()->route('libros.index')->with('success', 'Libro creado');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Libro $libro)
    {
        $categorias = Categoria::all();
        return view('admin.libros.edit', compact('libro', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Libro $libro)
    {
        $data = $request->only('titulo', 'autor', 'sinopsis', 'tipo', 'drive_file_id');

        if ($request->hasFile('portada')) {
            $data['portada'] = $request->file('portada')->store('portadas', 'public');
        }

        $libro->update($data);
        $libro->categorias()->sync($request->categorias);

        return redirect()->route('libros.index')->with('success', 'Libro actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Libro $libro)
    {
        $libro->delete();
        return back()->with('success', 'Libro eliminado');
    }
}
