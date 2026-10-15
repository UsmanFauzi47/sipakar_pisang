<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disease;

class DiseaseController extends Controller
{
    public function index()
    {
        $diseases = Disease::all();
        return view('disease.index', compact('diseases'));
    }

    public function create()
    {
        return view('disease.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'       => 'required|unique:diseases,code|max:10',
            'name'       => 'required',
            'local_name' => 'required',
        ]);

        Disease::create($request->only('code', 'name', 'local_name', 'description'));
        return redirect()->route('disease.index')->with('success', 'Penyakit berhasil ditambahkan');
    }

    public function edit($id)
    {
        $disease = Disease::findOrFail($id);
        return view('disease.edit', compact('disease'));
    }

    public function update(Request $request, $id)
    {
        $disease = Disease::findOrFail($id);
        $request->validate([
            'code'       => 'required|max:10|unique:diseases,code,' . $id,
            'name'       => 'required',
            'local_name' => 'required',
        ]);

        $disease->update($request->only('code', 'name', 'local_name', 'description'));
        return redirect()->route('disease.index')->with('success', 'Penyakit berhasil diperbarui');
    }

    public function destroy($id)
    {
        Disease::findOrFail($id)->delete();
        return redirect()->route('disease.index')->with('success', 'Penyakit berhasil dihapus');
    }
}