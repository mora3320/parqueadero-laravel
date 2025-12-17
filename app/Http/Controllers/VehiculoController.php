<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Listar vehículos (los que están dentro primero)
        $vehiculos = Vehiculo::orderByRaw('salida_at IS NOT NULL, created_at DESC')->get();

        return view('vehiculos.index', compact('vehiculos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vehiculos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'placa' => 'required|string|max:10',
            'tipo' => 'required|string|max:20',
            'propietario' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
        ]);

        Vehiculo::create($request->only([
            'placa',
            'tipo',
            'propietario',
            'observaciones',
        ]));

        return redirect()->route('vehiculos.index')
            ->with('success', 'Vehículo registrado correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehiculo $vehiculo)
    {
        return view('vehiculos.edit', compact('vehiculo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehiculo $vehiculo)
    {
        $request->validate([
            'placa' => 'required|string|max:10',
            'tipo' => 'required|string|max:20',
            'propietario' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
        ]);

        $vehiculo->update($request->only([
            'placa',
            'tipo',
            'propietario',
            'observaciones',
        ]));

        return redirect()->route('vehiculos.index')
            ->with('success', 'Vehículo actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     * Política: NO borrar, marcar salida.
     */
    public function destroy(Vehiculo $vehiculo)
    {
        $vehiculo->update([
            'salida_at' => now(),
        ]);

        return redirect()->route('vehiculos.index')
            ->with('success', 'Vehículo marcado como salido.');
    }
}
