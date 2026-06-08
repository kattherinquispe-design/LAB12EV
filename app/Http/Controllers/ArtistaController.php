<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\VerificaAdmin;
use App\Models\Artista;
use App\Support\MensajesValidacion;
use Illuminate\Http\Request;

class ArtistaController extends Controller
{
    use VerificaAdmin;

    public function index()
    {
        $artistas = Artista::all();

        return view('artistas.index', compact('artistas'));
    }

    public function create()
    {
        $this->verificarAdmin();

        return view('artistas.create');
    }

    public function store(Request $request)
    {
        $this->verificarAdmin();

        $request->validate([
            'nombre' => 'required|string|min:2|max:150',
            'nacionalidad' => 'required|string|min:2|max:100',
            'bio' => 'required|string|min:10|max:1000',
        ], MensajesValidacion::artista());

        Artista::create($request->only('nombre', 'nacionalidad', 'bio'));

        return redirect()->route('artistas.index')
            ->with('success', 'Artista creado correctamente.');
    }

    public function show(Artista $artista)
    {
        return view('artistas.show', compact('artista'));
    }

    public function edit(Artista $artista)
    {
        $this->verificarAdmin();

        return view('artistas.edit', compact('artista'));
    }

    public function update(Request $request, Artista $artista)
    {
        $this->verificarAdmin();

        $request->validate([
            'nombre' => 'required|string|min:2|max:150',
            'nacionalidad' => 'required|string|min:2|max:100',
            'bio' => 'required|string|min:10|max:1000',
        ], MensajesValidacion::artista());

        $artista->update($request->only('nombre', 'nacionalidad', 'bio'));

        return redirect()->route('artistas.index')
            ->with('success', 'Artista actualizado correctamente.');
    }

    public function destroy(Artista $artista)
    {
        $this->verificarAdmin();

        $artista->delete();

        return redirect()->route('artistas.index')
            ->with('success', 'Artista eliminado correctamente.');
    }
}
