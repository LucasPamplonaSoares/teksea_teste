<?php

namespace App\Http\Controllers\User;
use App\Models\User;
use App\Models\Document;
use App\Models\Sector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class UserController extends Controller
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
    public function index()
    {

        $user = Auth::user();
        $sectors = Sector::with('children')->whereNull('parent_id')->get();
    
        return view('user.dashboard', compact('sectors'));

    }

    

}
