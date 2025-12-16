<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lembaga;
use App\Models\Prestasi;

class PendidikanController extends Controller
{
    function index()
    {
        $lembaga = Lembaga::all();
        $prestasi = Prestasi::all();
        return view('pendidikan.index', compact('lembaga', 'prestasi'));
    }
    function prestasi()
    {
        $prestasi = Prestasi::latest()->paginate(9);
        return view('pendidikan.prestasi', compact('prestasi'));
    }
}

