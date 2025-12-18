<?php

namespace App\Http\Controllers;
use App\Models\Ejemplar;
use App\Models\Libro;
use Illuminate\Http\Request;
use App\Exports\EjemplaresExport;
use Maatwebsite\Excel\Facades\Excel;

class EjemplarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $ejemplares = Ejemplar::with('libro')
        ->orderBy('id', 'desc')
        ->get();

        if ($request->has('export') && $request->export == 'excel') {
        return Excel::download(new EjemplaresExport, 'ejemplares.xlsx');
    }

        return view('admin.ejemplares.index', compact('ejemplares'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $libros = Libro::where('tipo','fisico')->get();
        return view('admin.ejemplares.create', compact('libros')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'libro_id' => 'required|exists:libros,id',
            'codigo' => 'required|unique:ejemplars,codigo',
        ]);

        Ejemplar::create([
            'libro_id' => $request->libro_id,
            'codigo' => $request->codigo,
            'estado' => 'disponible',
        ]);

        return redirect()->route('ejemplares.index')
            ->with('success','Ejemplar creado correctamente');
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
    public function edit(Ejemplar $ejemplar)
    {
        $libros = Libro::where('tipo','fisico')->get();
        return view('admin.ejemplares.edit', compact('ejemplar','libros'));
    }

    public function update(Request $request, Ejemplar $ejemplar)
    {
        $ejemplar->update($request->only('libro_id','codigo'));

        return redirect()->route('ejemplares.index')
            ->with('success','Ejemplar actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ejemplar $ejemplar)
    {
        $ejemplar->delete();

        return back()->with('success','Ejemplar eliminado');
    }
}
