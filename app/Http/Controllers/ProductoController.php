<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::all();

        return view('productos.index', compact('productos'));
    }


    public function create()
    {
        return view('productos.create');
    }


    public function store(Request $request)
    {
        Producto::create([
            'nombre' => $request->nombre,
            'marca' => $request->marca,
            'precio' => $request->precio,
            'cantidad' => $request->cantidad
        ]);

        return redirect('/productos');
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        $producto = Producto::find($id);

        return view('productos.edit', compact('producto'));
    }


    public function update(Request $request, string $id)
    {
        $producto = Producto::find($id);

        $producto->update([
            'nombre' => $request->nombre,
            'marca' => $request->marca,
            'precio' => $request->precio,
            'cantidad' => $request->cantidad
        ]);

        return redirect('/productos');
    }


    public function destroy(string $id)
    {
        Producto::destroy($id);

        return redirect('/productos');
    }
}