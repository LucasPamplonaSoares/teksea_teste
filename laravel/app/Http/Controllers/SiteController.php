<?php

namespace App\Http\Controllers;
use App\Models\Aviso;
use App\Models\Gallery;
use App\Models\Blog;
use App\Models\Ramais;
use App\Models\Sector;
use App\Models\Eventos;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;



class SiteController extends Controller
{
    public function index(Request $request)
    {

        $avisos = Aviso::with('sector')->latest()->paginate(2);
        $galleries = Gallery::with('images')->latest()->paginate(3);
        $posts = Blog::latest()->paginate(2);

        $today = Carbon::today();
        $next7Days = Carbon::today()->addDays(7);

        // Formatamos como MM-DD para comparar só mês e dia
        $users = \App\Models\User::whereNotNull('birthday')
            ->whereRaw("DATE_FORMAT(birthday, '%m-%d') >= ?", [$today->format('m-d')])
            ->whereRaw("DATE_FORMAT(birthday, '%m-%d') <= ?", [$next7Days->format('m-d')])
            ->orderByRaw("DATE_FORMAT(birthday, '%m-%d')")
            ->get();

        $nextEvents = Eventos::whereDate('date', '>=', Carbon::today())
        ->orderBy('date')
        ->orderBy('time')
        ->limit(3)
        ->get();

        return view('intranet.home', compact('avisos','galleries','posts','users','nextEvents'));
    }


    public function ramais()
    {

        $ramais = Ramais::with('sector')
        ->orderBy('sector_id')
        ->orderBy('contact')
        ->get()
        ->groupBy('sector.name');


        return view('intranet.ramais', compact('ramais'));
    }


}
