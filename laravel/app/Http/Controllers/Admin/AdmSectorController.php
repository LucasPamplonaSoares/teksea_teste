<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sector;
use Illuminate\Http\Request;

class AdmSectorController extends Controller
{
    /**
     * Listar todos os setores
     */
    public function index()
    {
        $sectors = Sector::all();
        return view('backend.sectors.index', compact('sectors'));
    }

    /**
     * Mostrar o formulário de criação
     */
    public function create()
    {
        $sectors = Sector::all();
        return view('backend.sectors.create', compact('sectors'));
    }


    /**
     * Salvar novo setor
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:100|unique:sectors,name',
            'parent_id' => 'nullable|exists:sectors,id',
        ]);

        Sector::create([
            'name'      => $request->name,
            'parent_id' => $request->parent_id,
        ]);

        return redirect()->route('sectors.index')->with('success', 'Setor criado com sucesso!');
    }


    /**
     * Mostrar formulário de edição
     */
    public function edit(Sector $sector)
    {
        $sectors = Sector::where('id', '!=', $sector->id)->get();
        return view('backend.sectors.edit', compact('sector', 'sectors'));
    }


    /**
     * Atualizar setor
     */
    public function update(Request $request, Sector $sector)
    {
        $request->validate([
            'name'      => 'required|string|max:100|unique:sectors,name,' . $sector->id,
            'parent_id' => 'nullable|exists:sectors,id|not_in:' . $sector->id,
        ]);

        $sector->update([
            'name'      => $request->name,
            'parent_id' => $request->parent_id,
        ]);

        return redirect()->route('sectors.index')->with('success', 'Setor atualizado com sucesso!');
    }


    /**
     * Excluir setor
     */
    public function destroy(Sector $sector)
    {
        $sector->delete();

        return redirect()->route('sectors.index')->with('success', 'Setor excluído com sucesso!');
    }
}
