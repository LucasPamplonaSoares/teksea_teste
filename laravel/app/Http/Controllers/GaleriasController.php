<?php

namespace App\Http\Controllers;
use App\Models\Aviso;
use App\Models\Gallery;
use App\Models\Blog;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;



class GaleriasController extends Controller
{


    public function index()
    {

        $galleries = Gallery::with('images')->latest()->get();

        return view('intranet.galerias', compact('galleries'));

    }

    public function show(Gallery $gallery)
    {

        $images = $gallery->images;

        return view('intranet.galeria', compact('gallery', 'images'));

    }

   

}
