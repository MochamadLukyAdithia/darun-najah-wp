<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSosmedRequest;
use App\Http\Requests\UpdateSosmedRequest;
use App\Models\Sosmed;

class SosmedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sosmed = Sosmed::first();
        return view('kontak.index', compact('sosmed'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSosmedRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Sosmed $sosmed)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sosmed $sosmed)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSosmedRequest $request, Sosmed $sosmed)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sosmed $sosmed)
    {
        //
    }
}
