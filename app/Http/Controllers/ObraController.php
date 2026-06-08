<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\VerificaAdmin;
use App\Models\Artista;
use App\Models\Obra;
use App\Support\MensajesValidacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ObraController extends Controller
{
    use VerificaAdmin;

    public function index()
    {
        $obras = Obra::with('artista')->get();

        return view('obras.index', compact('obras'));
    }

    public function create()
    {
        $this->verificarAdmin();

        $artistas = Artista::all();

        return view('obras.create', compact('artistas'));
    }

    public function store(Request $request)
    {
        $this->verificarAdmin();

        $request->validate([
            'titulo' => 'required|string|min:2|max:200',
            'tecnica' => 'required|string|min:2|max:100',
            'anio' => 'required|integer|min:1000|max:'.date('Y'),
            'precio' => 'required|numeric|min:0',
            'artista_id' => 'required|exists:artistas,id',
            'imagen' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ], MensajesValidacion::obra());

        $data = $request->only('titulo', 'tecnica', 'anio', 'precio', 'artista_id');

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('obras', 'public');
        }

        Obra::create($data);

        return redirect()->route('obras.index')
            ->with('success', 'Obra creada correctamente.');
    }

    public function show(Obra $obra)
    {
        $obra->load('artista');

        return view('obras.show', compact('obra'));
    }

    public function edit(Obra $obra)
    {
        $this->verificarAdmin();

        $artistas = Artista::all();

        return view('obras.edit', compact('obra', 'artistas'));
    }

    public function update(Request $request, Obra $obra)
    {
        $this->verificarAdmin();

        $request->validate([
            'titulo' => 'required|string|min:2|max:200',
            'tecnica' => 'required|string|min:2|max:100',
            'anio' => 'required|integer|min:1000|max:'.date('Y'),
            'precio' => 'required|numeric|min:0',
            'artista_id' => 'required|exists:artistas,id',
            'imagen' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ], MensajesValidacion::obra());

        $data = $request->only('titulo', 'tecnica', 'anio', 'precio', 'artista_id');

        if ($request->hasFile('imagen')) {
            if ($obra->imagen) {
                Storage::disk('public')->delete($obra->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('obras', 'public');
        }

        $obra->update($data);

        return redirect()->route('obras.index')
            ->with('success', 'Obra actualizada correctamente.');
    }

    public function destroy(Obra $obra)
    {
        $this->verificarAdmin();

        if ($obra->imagen) {
            Storage::disk('public')->delete($obra->imagen);
        }

        $obra->delete();

        return redirect()->route('obras.index')
            ->with('success', 'Obra eliminada correctamente.');
    }
}
