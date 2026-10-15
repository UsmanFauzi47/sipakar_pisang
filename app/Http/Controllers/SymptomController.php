<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Symptom;

class SymptomController extends Controller
{
    public function index()
    {
        $symptoms = Symptom::all();
        return view('symptom.index', compact('symptoms'));
    }

    public function create()
    {
        return view('symptom.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:symptoms,code|max:10',
            'name' => 'required',
        ]);

        Symptom::create($request->only('code', 'name', 'description'));
        return redirect()->route('symptom.index')->with('success', 'Gejala berhasil ditambahkan');
    }

    public function edit($id)
    {
        $symptom = Symptom::findOrFail($id);
        return view('symptom.edit', compact('symptom'));
    }

    public function update(Request $request, $id)
    {
        $symptom = Symptom::findOrFail($id);
        $request->validate([
            'code' => 'required|max:10|unique:symptoms,code,' . $id,
            'name' => 'required',
        ]);

        $symptom->update($request->only('code', 'name', 'description'));
        return redirect()->route('symptom.index')->with('success', 'Gejala berhasil diperbarui');
    }

    public function destroy($id)
    {
        Symptom::findOrFail($id)->delete();
        return redirect()->route('symptom.index')->with('success', 'Gejala berhasil dihapus');
    }
}