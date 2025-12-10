<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // LISTADO
    public function index()
    {
        $clientes = Cliente::orderBy('nombre')->get();
        return view('clientes.index', compact('clientes'));
    }

    // FORMULARIO DE CREACIÓN
    public function create()
    {
        return view('clientes.create');
    }

    // GUARDAR EN BD
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'    => 'required|string|max:100',
            'apellido'  => 'nullable|string|max:100',
            'documento' => 'nullable|string|max:20',
            'telefono'  => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:150',
            'correo'    => 'nullable|email|max:100',
        ]);

        Cliente::create($data);

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente creado correctamente.');
    }

    // ELIMINAR
    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente eliminado correctamente.');
    }
}

