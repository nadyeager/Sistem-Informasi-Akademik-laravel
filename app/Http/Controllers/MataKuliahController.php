<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataKuliah;


class MataKuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mata_kuliah = MataKuliah::all();
        return view('matkul.index', compact('mata_kuliah'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('matkul.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:mata_kuliah,kode',
            'nama' => 'required',
            'sks' => 'required|integer|min:1|max:6',
        ]);
        MataKuliah::create($request->all());
        return redirect()->route('mata_kuliah.index')->with('success', 'Mata Kuliah created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mata_kuliah = MataKuliah::findOrFail($id);
        return view('matkul.show', compact('mata_kuliah'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mata_kuliah = MataKuliah::findOrFail($id);
        return view('matkul.update', compact('mata_kuliah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode' => 'required|unique:mata_kuliah,kode,' . $id,
            'nama' => 'required',
            'sks' => 'required|integer|min:1|max:6',
        ]);
        $mata_kuliah = MataKuliah::findOrFail($id);
        $mata_kuliah->update($request->all());
        return redirect()->route('mata_kuliah.index')->with('success', 'Mata Kuliah updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mata_kuliah = MataKuliah::findOrFail($id);
        $mata_kuliah->delete();
        return redirect()->route('mata_kuliah.index')->with('success', 'Mata Kuliah deleted successfully.');
    }
}
