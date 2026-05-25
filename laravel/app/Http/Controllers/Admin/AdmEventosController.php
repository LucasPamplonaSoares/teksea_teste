<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Eventos;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdmEventosController extends Controller
{
    public function index()
    {
        $eventos = Eventos::all();
        return view('backend.eventos.index', compact('eventos'));
    }

    public function create()
    {
        return view('backend.eventos.create');
    }
 
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'date'        => 'required|date',
            'time'        => 'required',
        ]);


        $evento = Eventos::create([
            'title'       => $request->title,
            'description' => $request->description,
            'date'        => $request->date,
            'time'        => $request->time,
            'user_id'     => Auth::id()
        ]);

        return redirect()->route('events.index')->with('success', 'Evento criado com sucesso!');
    }

    public function edit(Eventos $event)
    {
        return view('backend.eventos.edit', compact('event'));
    }

    public function update(Request $request, Eventos $evento)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'date'        => 'required|date',
            'time'        => 'required',
        ]);


        $evento->update([
            'title'       => $request->title,
            'description' => $request->description,
            'date'        => $request->date,
            'time'        => $request->time,
        ]);

        return redirect()->route('events.index')->with('success', 'Evento atualizado com sucesso!');
    }

    public function destroy(Eventos $evento)
    {

        $evento->delete();

        return redirect()->route('eventos.index')->with('success', 'Evento excluído com sucesso!');
    }
}
