<?php
namespace App\Http\Controllers;

use App\Models\Superhero;
use Illuminate\Http\Request;

class SuperheroController extends Controller
{
    public function index()
    {
        $superheroes = Superhero::orderBy('nombre_heroe')->get();
        return view('superheroes.index', compact('superheroes'));
    }

    public function create()
    {
        return view('superheroes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_real'  => 'required|max:100',
            'nombre_heroe' => 'required|max:100',
            'foto_url'     => 'nullable|url|max:500',
            'informacion'  => 'nullable|max:1000',
        ]);
        Superhero::create($request->only([
            'nombre_real','nombre_heroe','foto_url','informacion'
        ]));
        return redirect()->route('superheroes.index')
                         ->with('success', 'Superhéroe registrado.');
    }

    public function show(Superhero $superhero)
    {
        return view('superheroes.show', compact('superhero'));
    }

    public function edit(Superhero $superhero)
    {
        return view('superheroes.edit', compact('superhero'));
    }

    public function update(Request $request, Superhero $superhero)
    {
        $request->validate([
            'nombre_real'  => 'required|max:100',
            'nombre_heroe' => 'required|max:100',
            'foto_url'     => 'nullable|url|max:500',
            'informacion'  => 'nullable|max:1000',
        ]);
        $superhero->update($request->only([
            'nombre_real','nombre_heroe','foto_url','informacion'
        ]));
        return redirect()->route('superheroes.index')
                         ->with('success', 'Superhéroe actualizado.');
    }

    public function destroy(Superhero $superhero)
    {
        $superhero->delete();
        return redirect()->route('superheroes.index')
                         ->with('success', 'Superhéroe eliminado.');
    }
}