<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sejarah;
use App\Models\Pengasuh;

class ProfileController extends Controller
{
     public function index()
    {
        $sejarah = Sejarah::first();
        $pengasuh = Pengasuh::all();
        // dd( $sejarah);
        return view("profile.index", compact('sejarah', 'pengasuh'));
    }

}
