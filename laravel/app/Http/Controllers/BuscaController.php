<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aviso;
use App\Models\Blog;
use App\Models\Ramais;
use App\Models\Eventos;
use App\Models\Gallery;

class BuscaController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');

        $avisos = Aviso::where('title', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->get();

        $blogs = Blog::where('title', 'like', "%{$query}%")
            ->orWhere('content', 'like', "%{$query}%")
            ->get();

        $ramais = Ramais::where('contact', 'like', "%{$query}%")
            ->orWhere('number', 'like', "%{$query}%")
            ->get();

        $eventos = Eventos::where('title', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->get();

        $galerias = Gallery::where('title', 'like', "%{$query}%")
            ->get();

        return view('intranet.busca', compact('query', 'avisos', 'blogs', 'ramais', 'eventos', 'galerias'));
    }
}
