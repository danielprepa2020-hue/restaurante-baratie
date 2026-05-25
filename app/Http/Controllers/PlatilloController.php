<?php

namespace App\Http\Controllers;

use App\Models\Platillo;
use App\Models\Categoria;
use Illuminate\Http\Request;

class PlatilloController extends Controller
{
    public function index()
    {
        $platillos = Platillo::with('categoria')->get();

        return view('platillos.index', compact('platillos'));
    }

    public function create()
    {
        $categorias = Categoria::all();

        return view('platillos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'descripcion' => 'required',
            'precio' => 'required|numeric|min:1',
            'categoria_id' => 'required',
        ]);

        Platillo::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'categoria_id' => $request->categoria_id,
            'disponible' => $request->has('disponible'),
        ]);

        return redirect('/platillos')
            ->with('success', 'Platillo creado correctamente');
    }

    public function show(string $id)
    {
        $platillo = Platillo::findOrFail($id);

        return view('platillos.show', compact('platillo'));
    }

    public function edit(string $id)
    {
        $platillo = Platillo::findOrFail($id);

        $categorias = Categoria::all();

        return view('platillos.edit', compact('platillo', 'categorias'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'descripcion' => 'required',
            'precio' => 'required|numeric|min:1',
            'categoria_id' => 'required',
        ]);

        $platillo = Platillo::findOrFail($id);

        $platillo->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'categoria_id' => $request->categoria_id,
            'disponible' => $request->has('disponible'),
        ]);

        return redirect()->route('platillos.index')
            ->with('success', 'Platillo actualizado correctamente');
    }

    public function cambiarDisponibilidad(string $id)
    {
        $platillo = Platillo::findOrFail($id);

        $platillo->disponible = !$platillo->disponible;

        $platillo->save();

        return redirect()->route('platillos.index')
            ->with('success', 'Disponibilidad actualizada correctamente');
    }

    public function destroy(string $id)
    {
        $platillo = Platillo::findOrFail($id);

        $platillo->delete();

        return redirect()->route('platillos.index')
            ->with('success', 'Platillo eliminado correctamente');
    }
}