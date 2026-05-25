<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aviso;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdmAvisosController extends Controller
{
    public function index()
    {
        $avisos = Aviso::with('sector')->get();
        return view('backend.avisos.index', compact('avisos'));
    }

    public function create()
    {
        $sectors = Sector::all();
        return view('backend.avisos.create',compact('sectors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'date'        => 'required|date',
            'image'       => 'nullable|image',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('avisos', 'public');
        }

        $aviso = Aviso::create([
            'title'       => $request->title,
            'description' => $request->description,
            'date'        => $request->date,
            'cover_image'       => $imagePath,
            'user_id'     => Auth::id(),
            'sector_id'   => $request->sector_id,
            'is_public'   => $request->boolean('is_public'),
        ]);


        // notificar usuários após salvar
        $users = $request->boolean('is_public')
            ? \App\Models\User::all()
            : \App\Models\User::where('sector_id', $request->sector_id)->get();

        foreach ($users as $user) {
            \Mail::to($user->email)->queue(new \App\Mail\AvisoCriado($aviso));
        }

        return redirect()->route('warnings.index')->with('success', 'Aviso criado com sucesso!');
    }

    public function edit(Aviso $aviso)
    {
        return view('backend.avisos.create', compact('aviso'));
    }

    public function update(Request $request, Aviso $aviso)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'date'        => 'required|date',
            'image'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($aviso->image) {
                Storage::disk('public')->delete($aviso->image);
            }
            $aviso->image = $request->file('image')->store('avisos', 'public');
        }

        $aviso->update([
            'title'       => $request->title,
            'description' => $request->description,
            'date'        => $request->date,
        ]);

        return redirect()->route('warnings.index')->with('success', 'Aviso atualizado com sucesso!');
    }

    public function destroy(Aviso $warning)
    {
        if ($warning->image) {
            Storage::disk('public')->delete($warning->image);
        }

        $warning->delete();

        return redirect()->route('warnings.index')->with('success', 'Aviso excluído com sucesso!');
    }
}
