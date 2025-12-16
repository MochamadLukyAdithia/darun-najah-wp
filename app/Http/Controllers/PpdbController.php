<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Dokumen;

class PpdbController extends Controller
{
    function index()
    {
        $dokumen = Dokumen::first();
        $banner = Banner::where('kategori', 'ppdb')->get();
        return view('ppdb.index', compact('banner', 'dokumen'));
    }
}
