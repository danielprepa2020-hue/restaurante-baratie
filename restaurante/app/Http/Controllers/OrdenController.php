<?php

namespace App\Http\Controllers;

use App\Models\Platillo;
use App\Models\Orden;
use App\Models\DetalleOrden;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrdenController extends Controller
{
    public function menu()
    {
        $platillos = Platillo::where('disponible', true)->get();

        return view('menu', compact('platillos'));
    }

    public function store(Request $request)
    {
        $total = 0;

        $cantidades = $request->input('cantidad', []);

        foreach ($cantidades as $id => $cantidad)
        {
            $platillo = Platillo::find($id);

            if ($platillo && $cantidad > 0)
            {
                $total += $platillo->precio * $cantidad;
            }
        }

        $orden = Orden::create([
            'user_id' => Auth::id(),
            'estado' => 'pendiente',
            'total' => $total,
        ]);

        foreach ($cantidades as $id => $cantidad)
        {
            $platillo = Platillo::find($id);

            if ($platillo && $cantidad > 0)
            {
                DetalleOrden::create([
                    'orden_id' => $orden->id,
                    'platillo_id' => $platillo->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $platillo->precio,
                    'subtotal' => $platillo->precio * $cantidad,
                ]);
            }
        }

        return redirect('/menu')
            ->with('success', 'Orden creada correctamente');
    }

    public function index()
    {
        if (
            auth()->user()->role == 'cocinero' ||
            auth()->user()->role == 'admin'
        ) {
            $ordenes = Orden::with(['detalles.platillo', 'user'])
                ->oldest()
                ->get();
        } else {
            $ordenes = Orden::with(['detalles.platillo'])
                ->where('user_id', auth()->id())
                ->oldest()
                ->get();
        }

        return view('ordenes.index', compact('ordenes'));
    }

    public function cambiarEstado($id)
    {
        $orden = Orden::findOrFail($id);

        if ($orden->estado == 'pendiente')
        {
            $orden->estado = 'en_preparacion';
        }
        elseif ($orden->estado == 'en_preparacion')
        {
            $orden->estado = 'lista';
        }

        $orden->save();

        return redirect('/ordenes')
            ->with('success', 'Estado actualizado correctamente');
    }
}