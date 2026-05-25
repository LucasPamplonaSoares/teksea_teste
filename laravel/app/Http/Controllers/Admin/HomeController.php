<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;



class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {


       return view('backend.dashboard');
    }




    public function getChartData()
    {
        $dates = collect();
        $leadsData = collect();
        $interestsData = collect();

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i)->format('Y-m-d');

            $dates->push(Carbon::parse($date)->format('d M'));
            $leadsData->push(Lead::whereDate('created_at', $date)->count());
            $interestsData->push(Interest::whereDate('created_at', $date)->count());
        }

        return response()->json([
            'dates' => $dates,
            'leads' => $leadsData,
            'interests' => $interestsData
        ]);
    }

    public function getInterestBySector()
    {
        $dates = collect();
        $vendasData = collect();
        $locacaoData = collect();

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i)->format('Y-m-d');
            $dates->push(Carbon::parse($date)->format('d M'));

            // 🔹 Interesses em imóveis de VENDA
            $vendasCount = Interest::whereDate('created_at', $date)
                ->whereHas('property', function ($q) {
                    $q->whereRaw("LOWER(tipo_negocio) = 'venda'");
                })
                ->count();

            // 🔹 Interesses em imóveis de LOCAÇÃO
            $locacaoCount = Interest::whereDate('created_at', $date)
                ->whereHas('property', function ($q) {
                    $q->whereRaw("LOWER(tipo_negocio) IN ('locacao', 'locação')");
                })
                ->count();

            $vendasData->push($vendasCount);
            $locacaoData->push($locacaoCount);
        }

        return response()->json([
            'dates' => $dates,
            'vendas' => $vendasData,
            'locacao' => $locacaoData,
        ]);
    }
}
