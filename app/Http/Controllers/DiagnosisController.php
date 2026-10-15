<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Diagnosis;
use App\Models\Disease;
use App\Models\Symptom;
use App\Models\DiagnosisSymptom;
use App\Models\KnowledgeBase;

class DiagnosisController extends Controller
{
    public function index()
    {
        return view('diagnosis.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $image     = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/diagnoses'), $imageName);
        $imagePath = 'uploads/diagnoses/' . $imageName;

        try {
            $response = Http::attach(
                'image',
                file_get_contents(public_path($imagePath)),
                $imageName
            )->post(env('PYTHON_API_URL') . '/analyze');

            if (!$response->successful()) {
                if (file_exists(public_path($imagePath))) {
                    unlink(public_path($imagePath));
                }
                return back()->with('error', 'Gagal memproses gambar: ' . $response->body());
            }

            $apiResult = $response->json();

        } catch (\Exception $e) {
            if (file_exists(public_path($imagePath))) {
                unlink(public_path($imagePath));
            }
            return back()->with('error', 'Python API tidak dapat dihubungi: ' . $e->getMessage());
        }

        if (isset($apiResult['rejected']) && $apiResult['rejected'] === true) {
            if (file_exists(public_path($imagePath))) {
                unlink(public_path($imagePath));
            }
            $message = $apiResult['message'] ?? 'Gambar yang diupload bukan daun pisang.';
            return back()->with('error', $message);
        }

        $symptoms      = Symptom::all()->keyBy('code');
        $detectedIds   = [];
        $confidenceMap = [];

        foreach ($apiResult['symptoms'] as $code => $detected) {
            if (isset($symptoms[$code])) {
                $symptomId = $symptoms[$code]->id;
                if ($detected) {
                    $detectedIds[] = $symptomId;
                }
                $confidenceMap[$symptomId] = $apiResult['confidence'][$code] ?? 0.0;
            }
        }

        $mlProbabilities = $apiResult['ml_probabilities'] ?? [];
        $topConfidence   = $apiResult['top_confidence'] ?? 0.0;

        $cfResults  = $this->hitungCF($detectedIds, $mlProbabilities);
        $maxDisease = collect($cfResults)->first();

        $diagnosis = Diagnosis::create([
            'image_path'          => $imagePath,
            'image_original_name' => $image->getClientOriginalName(),
            'result_disease_id'   => $maxDisease['disease_id'],
            'cf_value'            => $maxDisease['cf'],
            'all_cf_results'      => $cfResults,
            'ml_probabilities'    => $mlProbabilities,
            'ml_confidence'       => $topConfidence,
            'is_banana'           => true,
            'status'              => 'pending',
        ]);

        foreach ($symptoms as $code => $symptom) {
            DiagnosisSymptom::create([
                'diagnosis_id' => $diagnosis->id,
                'symptom_id'   => $symptom->id,
                'detected'     => in_array($symptom->id, $detectedIds),
                'confidence'   => $confidenceMap[$symptom->id] ?? 0.0,
            ]);
        }

        return redirect()->route('diagnosis.show', $diagnosis->id);
    }

    private function hitungCF(array $detectedSymptoms, array $mlProbabilities = [])
    {
        $diseases = Disease::all();
        $symptoms = Symptom::whereIn('id', $detectedSymptoms)->get()->keyBy('id');
        $results  = [];

        foreach ($diseases as $disease) {
            $cfValues    = [];
            $stepDetails = [];

            $mlProb = $mlProbabilities[$disease->code] ?? 0.0;

            foreach ($detectedSymptoms as $symptomId) {
                $kb = KnowledgeBase::where('disease_id', $disease->id)
                    ->where('symptom_id', $symptomId)
                    ->first();

                if (!$kb) continue;

                $cfPakar    = round($kb->mb - $kb->md, 4);
                $cfAdjusted = round($cfPakar * $mlProb, 4);

                $symptomName = $symptoms[$symptomId]->name ?? '-';
                $symptomCode = $symptoms[$symptomId]->code ?? '-';

                $stepDetails[] = [
                    'symptom_code' => $symptomCode,
                    'symptom_name' => $symptomName,
                    'mb'           => $kb->mb,
                    'md'           => $kb->md,
                    'cf_pakar'     => $cfPakar,
                    'ml_prob'      => $mlProb,
                    'cf_single'    => $cfAdjusted,
                    'included'     => $cfAdjusted > 0.1,
                ];

                if ($cfAdjusted > 0.1) {
                    $cfValues[] = $cfAdjusted;
                }
            }

            rsort($cfValues);

            $cfCombined       = $this->kombinasikanCF($cfValues);
            $combinationSteps = $this->buatLangkahKombinasi($cfValues);

            $results[] = [
                'disease_id'        => $disease->id,
                'disease_code'      => $disease->code,
                'disease_name'      => $disease->name,
                'local_name'        => $disease->local_name,
                'cf'                => round(max($cfCombined, 0), 4),
                'ml_prob'           => $mlProb,
                'step_details'      => $stepDetails,
                'combination_steps' => $combinationSteps,
                'gejala_dipakai'    => count($cfValues),
            ];
        }

        usort($results, fn($a, $b) => $b['cf'] <=> $a['cf']);

        return $results;
    }

    /**
     * Kombinasi CF bertingkat (rumus Shortliffe-Buchanan).
     * Dipisah dari hitungCF() supaya bisa diuji terpisah (White Box Testing).
     */
    protected function kombinasikanCF(array $cfValues): float
    {
        $cfCombined = 0;
        foreach ($cfValues as $i => $cf) {
            if ($i === 0) {
                $cfCombined = $cf;
            } else {
                $cfCombined = round($cfCombined + $cf * (1 - $cfCombined), 4);
            }
        }
        return round(max($cfCombined, 0), 4);
    }

    protected function buatLangkahKombinasi(array $cfValues): array
    {
        $cfCombined = 0;
        $steps      = [];
        foreach ($cfValues as $i => $cf) {
            if ($i === 0) {
                $cfCombined = $cf;
                $steps[]    = "Step 1: CF = {$cf}";
            } else {
                $prev       = round($cfCombined, 4);
                $cfCombined = round($cfCombined + $cf * (1 - $cfCombined), 4);
                $step       = $i + 1;
                $steps[]    = "Step {$step}: CF = {$prev} + {$cf} x (1 - {$prev}) = {$cfCombined}";
            }
        }
        return $steps;
    }

    public function show($id)
    {
        $diagnosis  = Diagnosis::with(['resultDisease', 'diagnosisSymptoms.symptom'])->findOrFail($id);
        $cfResults  = collect($diagnosis->all_cf_results)->values();
        $references = \App\Models\Sample::where('disease_id', $diagnosis->result_disease_id)
                        ->where('is_reference', true)
                        ->get();

        return view('diagnosis.show', compact('diagnosis', 'cfResults', 'references'));
    }

    public function riwayat()
    {
        $diagnoses = Diagnosis::with('resultDisease')->latest()->paginate(10);
        return view('diagnosis.riwayat', compact('diagnoses'));
    }

    public function destroy($id)
    {
        $diagnosis = Diagnosis::findOrFail($id);
        if (file_exists(public_path($diagnosis->image_path))) {
            unlink(public_path($diagnosis->image_path));
        }
        $diagnosis->delete();
        return redirect()->route('diagnosis.riwayat')->with('success', 'Data diagnosa berhasil dihapus');
    }
}