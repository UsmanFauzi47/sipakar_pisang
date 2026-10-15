<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\KnowledgeBase;
use App\Models\Disease;
use App\Models\Symptom;
class KnowledgeBaseController extends Controller
{
    public function index()
    {
        $diseases = Disease::all();
        $symptoms = Symptom::all();
        $kb       = KnowledgeBase::all()->groupBy('disease_id');
        return view('kb.index', compact('diseases', 'symptoms', 'kb'));
    }
    public function update(Request $request, $diseaseId, $symptomId)
    {
        if ($request->has('mb')) {
            $request->validate(['mb' => 'required|numeric|min:0|max:0.9']);
            KnowledgeBase::where('disease_id', $diseaseId)
                ->where('symptom_id', $symptomId)
                ->update(['mb' => $request->mb]);
            return back()->with('success', 'Nilai MB berhasil diperbarui');
        }

        if ($request->has('md')) {
            $request->validate(['md' => 'required|numeric|min:0|max:0.9']);
            KnowledgeBase::where('disease_id', $diseaseId)
                ->where('symptom_id', $symptomId)
                ->update(['md' => $request->md]);
            return back()->with('success', 'Nilai MD berhasil diperbarui');
        }

        return back();
    }
}