<?php

namespace App\Http\Controllers;
use App\Models\Aviso;
use App\Models\Gallery;
use App\Models\Blog;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;



class ComunicadosController extends Controller
{


    public function comunicados()
    {

        $avisos = Aviso::with('sector')->latest()->get();

        return view('intranet.comunicados', compact('avisos'));
    }

    public function show($slug)
    {

        $aviso = Aviso::with('sector')->where('slug', $slug)->first();

        return view('intranet.comunicado', compact('aviso'));
    }

   

}
