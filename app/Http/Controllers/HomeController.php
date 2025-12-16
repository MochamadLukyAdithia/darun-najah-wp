<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Statistik;
use App\Models\Banner;
use App\Models\Pengasuh;
use App\Models\Lembaga;
use App\Models\News;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        $statistik = Statistik::latest('id_statistik')->first();
        $banner = Banner::first();
        $pengasuh = Pengasuh::all();
        $lembaga = Lembaga::all();
        $news = News::latest()->take(4)->get();
        return view('welcome', compact('statistik', 'banner', 'pengasuh', 'lembaga', 'news'));
    }
}
