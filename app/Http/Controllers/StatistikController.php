<?php

namespace App\Http\Controllers;

use App\Models\Statistik;
use Illuminate\Http\Request;
use App\Http\Requests\StoreStatistikRequest;

class StatistikController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {

        $statistik = Statistik::latest('id_statistik')->first();
        return view('welcome', compact('statistik'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Tampilkan form create
        return view('statistik.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStatistikRequest $request)
    {

        Statistik::create($request->validated());

        return redirect()->route('statistik.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function show(Statistik $statistik)
    {
        // Kirim satu data ke view
        return view('statistik.show', compact('statistik'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Statistik $statistik)
    {
        // Kirim data yang mau di-edit
        return view('statistik.edit', compact('statistik'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Statistik $statistik)
    {
        $request->validate([
            'santri_putra' => 'required|integer',
            'santri_putri' => 'required|integer',
            'lembaga_pendidikan' => 'required|integer',
            'pengajar' => 'required|integer',
            'ekstra_kurikuler' => 'required|integer',
            'unit_usaha' => 'required|integer',
        ]);

        $statistik->update($request->all());

        return redirect()->route('statistik.index')->with('success', 'Data berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Statistik $statistik)
    {
        $statistik->delete();

        return redirect()->route('statistik.index')->with('success', 'Data berhasil dihapus!');
    }
}
