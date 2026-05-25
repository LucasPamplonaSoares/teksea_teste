<?php

namespace App\Http\Controllers;
use App\Models\Aviso;
use App\Models\Gallery;
use App\Models\Blog;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;



class NewsController extends Controller
{


    public function index()
    {

        $posts = Blog::latest()->get();

        return view('intranet.noticias', compact('posts'));

    }

    public function show($slug)
    {

        $post = Blog::where('slug', $slug)->first();

        return view('intranet.noticia', compact('post'));
    }

   

}
