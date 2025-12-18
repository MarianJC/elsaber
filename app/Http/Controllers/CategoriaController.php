<?php

namespace App\Http\Controllers;
use App\Exports\CategoriasExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categorias = Categoria::orderBy('id', 'desc')->get();

        if ($request->has('export') && $request->export == 'excel') {
            return Excel::download(new CategoriasExport, 'categorias.xlsx');
        }

        return view('admin.categorias.index', compact('categorias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categorias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100'
        ]);

        Categoria::create($request->only('nombre'));

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría creada');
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
    public function edit(Categoria $categoria)
    {
        return view('admin.categorias.edit', compact('categoria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categoria)
    {
        $request->validate([
            'nombre' => 'required|string|max:100'
        ]);

        $categoria->update($request->only('nombre'));

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría actualizada');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return back()->with('success', 'Categoría eliminada');
    }
}
