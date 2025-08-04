<?php

namespace App\Http\Controllers;

use App\Models\ketinggian;
use Illuminate\Http\Request;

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
    public function index()
    {
        
     
        // $ptt_absen = GuruPTTAbsen::where('tgl', $tanggal)->count();
        return view('home');
    }
}
