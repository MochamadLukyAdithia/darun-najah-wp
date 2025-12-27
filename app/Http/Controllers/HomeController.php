<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Statistik;
use App\Models\Banner;
use App\Models\Pengasuh;
use App\Models\Lembaga;
use App\Models\News;
use App\Models\Ekstrakulikuler;
use App\Models\Unitusaha;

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
        $ekstrakulikuler = Ekstrakulikuler::all();
        $unitusaha = Unitusaha::all();
        $berita = News::latest()->take(4)->get();
        return view('welcome', compact('statistik', 'banner', 'pengasuh', 'lembaga', 'ekstrakulikuler', 'unitusaha', 'berita'));
    }
}
