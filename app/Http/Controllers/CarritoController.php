<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\VerificaUsuario;
use App\Models\Obra;

class CarritoController extends Controller
{
    use VerificaUsuario;

    public function index()
    {
        $this->verificarUsuario();

        $carrito = session()->get('carrito', []);

        return view('carrito.index', compact('carrito'));
    }

    public function agregar($obra)
    {
        $this->verificarUsuario();

        $obra = Obra::findOrFail($obra);
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$obra->id])) {
            $carrito[$obra->id]['cantidad']++;
        } else {
            $carrito[$obra->id] = [
                'nombre' => $obra->titulo,
                'precio' => $obra->precio,
                'imagen' => $obra->imagen,
                'cantidad' => 1,
            ];
        }

        session()->put('carrito', $carrito);

        return back()->with('success', 'Obra agregada al carrito.');
    }

    public function eliminar($id)
    {
        $this->verificarUsuario();

        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
        }

        return redirect()->route('carrito.index')->with('success', 'Ítem eliminado del carrito.');
    }

    public function vaciar()
    {
        $this->verificarUsuario();

        session()->forget('carrito');

        return redirect()->route('carrito.index')->with('success', 'Carrito vaciado correctamente.');
    }
}
