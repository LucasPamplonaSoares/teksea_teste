<?php

namespace App\Http\Controllers\Admin;
use App\Models\Ramais;
use App\Models\Sector;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdmRamaisController extends Controller
{
    /**
     * Listar todos os ramais
     */
    public function index()
    {
        $ramais = Ramais::with('sector')->orderBy('sector_id')->get();
        return view('backend.ramais.index', compact('ramais'));
    }

    /**
     * Mostrar formulário de criação
     */
    public function create()
    {
        $sectors = Sector::all();
        return view('backend.ramais.create', compact('sectors'));
    }

    /**
     * Armazenar novo ramal
     */
    public function store(Request $request)
    {
        $request->validate([
            'number'     => 'required|string|max:20',
            'contact'    => 'required|string|max:100',
            'sector_id'  => 'nullable|exists:sectors,id',
        ]);

        Ramais::create($request->only(['number', 'contact', 'sector_id']));

        return redirect()->route('extensions.index')->with('success', 'Ramal cadastrado com sucesso.');
    }

    public function edit(Ramais $extension)
    {
        $sectors = Sector::all();
        return view('backend.ramais.edit', [
            'ramai' => $extension,
            'sectors' => $sectors
        ]);
    }


    public function update(Request $request, Ramais $extension)
    {
        $request->validate([
            'number'     => 'required|string|max:20',
            'contact'    => 'required|string|max:100',
            'sector_id'  => 'nullable|exists:sectors,id',
        ]);

        $extension->update($request->only(['number', 'contact', 'sector_id']));

        return redirect()->route('extensions.index')->with('success', 'Ramal atualizado com sucesso.');
    }

    /**
     * Excluir ramal
     */
    public function destroy(Ramais $extension)
    {
        $extension->delete();

        return redirect()->route('extensions.index')->with('success', 'Ramal excluído com sucesso.');
    }
}