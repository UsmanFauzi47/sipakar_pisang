@extends('layouts.app')
@section('title', 'Hasil diagnosa')
@section('subtitle', 'Detail hasil analisis citra daun')
@section('topbar-action')
    <a href="{{ route('diagnosis.index') }}" class="btn btn-secondary btn-sm">← Diagnosa baru</a>
@endsection

@section('content')

@if(!$diagnosis->is_banana)

    {{-- TAMPILAN KHUSUS BUKAN DAUN PISANG --}}
    <div style="max-width:560px;margin:0 auto;text-align:center;">

        <div style="background:#FFF3CD;border:1px solid #FFCA2C;border-radius:12px;
            padding:24px 28px;margin-bottom:24px;text-align:left;">
            <div style="display:flex;gap:12px;align-items:flex-start;">
                <span style="font-size:24px;">⚠️</span>
                <div>
                    <div style="font-size:14px;font-weight:600;color:#856404;margin-bottom:6px;">
                        Gambar tidak teridentifikasi sebagai daun pisang
                    </div>
                    <div style="font-size:12px;color:#997404;line-height:1.6;">
                        Model mendeteksi bahwa gambar yang diupload kemungkinan bukan daun pisang.
                        Diagnosa penyakit tidak dapat dilakukan. Pastikan foto menampilkan
                        <strong>daun pisang</strong> secara jelas untuk mendapatkan hasil diagnosa yang akurat.
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom:24px;">
            <div class="card-header"><span class="card-title">Gambar yang diupload</span></div>
            <div class="card-body">
                <img src="{{ asset($diagnosis->image_path) }}" alt="Gambar"
                    style="width:100%;border-radius:8px;object-fit:cover;max-height:300px;background:#EEEADE;">
                <div style="font-size:11px;color:#aaa;margin-top:7px;">
                    {{ $diagnosis->image_original_name ?? '-' }}
                </div>
            </div>
        </div>

        <div style="padding:16px;background:#F7F6F2;border-radius:10px;font-size:12px;color:#888;margin-bottom:24px;text-align:left;">
            <div style="font-weight:500;color:#555;margin-bottom:6px;">Tips foto yang baik:</div>
            <div style="display:flex;flex-direction:column;gap:4px;">
                <div>✓ Pastikan daun pisang terlihat jelas dan mengisi sebagian besar frame</div>
                <div>✓ Gunakan pencahayaan yang cukup, hindari backlight</div>
                <div>✓ Foto dari jarak dekat agar detail daun terlihat</div>
                <div>✓ Format JPG atau PNG, maksimal 5MB</div>
            </div>
        </div>

        <a href="{{ route('diagnosis.index') }}"
            style="display:inline-block;background:#3B6D11;color:#fff;padding:12px 32px;
            border-radius:8px;font-size:13px;font-weight:500;text-decoration:none;">
            Upload gambar baru
        </a>

    </div>

@else

    {{-- TAMPILAN NORMAL DAUN PISANG --}}
    <div class="grid-2">

        {{-- KOLOM KIRI --}}
        <div>

            <div class="card">
                <div class="card-header"><span class="card-title">Citra yang dianalisis</span></div>
                <div class="card-body">
                    <img src="{{ asset($diagnosis->image_path) }}" alt="Daun"
                        style="width:100%;border-radius:8px;object-fit:cover;max-height:200px;background:#EEEADE;">
                    <div style="font-size:11px;color:#aaa;margin-top:7px;">{{ $diagnosis->image_original_name ?? '-' }}</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><span class="card-title">Gejala terdeteksi</span></div>
                <div class="card-body" style="padding:8px 16px;">
                    @foreach($diagnosis->diagnosisSymptoms as $ds)
                    <div style="display:flex;gap:10px;align-items:flex-start;padding:9px 0;border-bottom:0.5px solid #F0EDE6;">
                        <span style="min-width:32px;height:20px;border-radius:4px;font-size:10px;font-weight:500;
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;
                            background:{{ $ds->detected ? '#EAF3DE' : '#F0EDE6' }};
                            color:{{ $ds->detected ? '#27500A' : '#B4B2A9' }};">
                            {{ $ds->symptom->code }}
                        </span>
                        <div>
                            <div style="font-size:12px;font-weight:500;margin-bottom:2px;
                                color:{{ $ds->detected ? '#1C1C1A' : '#B4B2A9' }};">
                                {{ $ds->detected ? '✓' : '✗' }} {{ $ds->symptom->name }}
                            </div>
                            @if($ds->detected && $ds->symptom->indication)
                            <div style="font-size:11px;color:#888;line-height:1.4;">{{ $ds->symptom->indication }}</div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            @if(isset($references) && $references->count() > 0)
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Gambar referensi</span>
                    <span class="badge badge-gray">Dataset Kaggle</span>
                </div>
                <div class="card-body">
                    <div style="font-size:11px;color:#888;margin-bottom:10px;">
                        Contoh citra <strong>{{ $diagnosis->resultDisease->name }}</strong> dari dataset terverifikasi.
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                        @foreach($references as $ref)
                        <div>
                            <img src="{{ asset($ref->image_path) }}" alt="{{ $ref->label }}"
                                style="width:100%;height:110px;object-fit:cover;border-radius:7px;border:0.5px solid #E8E5DC;">
                            <div style="font-size:10px;color:#aaa;margin-top:3px;text-align:center;">Sampel {{ $loop->iteration }}</div>
                        </div>
                        @endforeach
                    </div>
                    <div style="margin-top:10px;padding:9px 11px;border-left:2px solid #3B6D11;
                        border-radius:0 6px 6px 0;background:#F7F6F2;font-size:10px;color:#888;">
                        Sumber: <em>Banana Leaf Disease Dataset</em> (Kaggle) : gambar lapangan yang
                        dikumpulkan dan dikategorikan berdasarkan jenis penyakit.
                    </div>
                </div>
            </div>
            @endif

        </div>

        {{-- KOLOM KANAN --}}
        <div>

            {{-- PRIORITY 4.1 — Warning kalau ML confidence rendah --}}
            @if(($diagnosis->ml_confidence ?? 0) > 0 && $diagnosis->ml_confidence < 0.7)
            <div style="background:#FFF8E8;border:1px solid #F2A623;border-radius:10px;
                padding:14px 16px;margin-bottom:16px;">
                <div style="display:flex;gap:10px;align-items:flex-start;">
                    <span style="font-size:18px;">⚠️</span>
                    <div>
                        <div style="font-size:13px;font-weight:500;color:#854F0B;margin-bottom:4px;">
                            Hasil diagnosa kurang meyakinkan
                        </div>
                        <div style="font-size:11.5px;color:#633806;line-height:1.6;">
                            Sistem mendeteksi penyakit dengan tingkat keyakinan ML yang rendah
                            ({{ number_format($diagnosis->ml_confidence * 100, 1) }}%).
                            Ini mungkin disebabkan oleh kualitas gambar yang kurang jelas,
                            pencahayaan tidak ideal, atau kondisi daun yang ambigu.
                            Pertimbangkan untuk upload ulang dengan foto yang lebih jelas.
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="card">
                <div class="card-header"><span class="card-title">Hasil diagnosa</span></div>
                <div class="card-body">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px;gap:16px;">
                        <div style="flex:1;">
                            <div style="font-size:20px;font-weight:500;color:#1C1C1A;">
                                {{ $diagnosis->resultDisease?->name ?? 'Tidak terdeteksi' }}
                            </div>
                            <div style="font-size:12px;color:#999;margin-top:2px;">
                                {{ $diagnosis->resultDisease?->local_name }}
                            </div>
                            @php
                                $cf = $diagnosis->cf_value;
                                if ($cf >= 0.8)      { $l = 'Sangat Yakin'; $c = 'badge-success'; }
                                elseif ($cf >= 0.6)  { $l = 'Yakin';        $c = 'badge-success'; }
                                elseif ($cf >= 0.4)  { $l = 'Cukup Yakin';  $c = 'badge-warning'; }
                                elseif ($cf >= 0.2)  { $l = 'Kurang Yakin'; $c = 'badge-warning'; }
                                else                 { $l = 'Tidak Yakin';  $c = 'badge-gray';    }
                            @endphp
                            <span class="badge {{ $c }}" style="margin-top:8px;display:inline-block;">{{ $l }}</span>
                        </div>
                        <div style="display:flex;gap:10px;">
                            <div style="text-align:right;padding:10px 14px;background:#F7F6F2;border-radius:8px;min-width:110px;">
                                <div style="font-size:10px;color:#999;margin-bottom:3px;text-transform:uppercase;letter-spacing:.04em;">CF Pakar</div>
                                <div style="font-size:26px;font-weight:500;color:#1C1C1A;line-height:1;">
                                    {{ number_format($diagnosis->cf_value, 4) }}
                                </div>
                                <div style="font-size:10px;color:#888;margin-top:3px;">
                                    {{ number_format($diagnosis->cf_value * 100, 1) }}%
                                </div>
                            </div>
                            {{-- 
                            <div style="text-align:right;padding:10px 14px;background:#EEF3E4;border-radius:8px;min-width:110px;">
                                <div style="font-size:10px;color:#3B6D11;margin-bottom:3px;text-transform:uppercase;letter-spacing:.04em;">ML Confidence</div>
                                <div style="font-size:26px;font-weight:500;color:#27500A;line-height:1;">
                                    {{ number_format($diagnosis->ml_confidence ?? 0, 4) }}
                                </div>
                                <div style="font-size:10px;color:#3B6D11;margin-top:3px;">
                                    {{ number_format(($diagnosis->ml_confidence ?? 0) * 100, 1) }}%
                                </div>
                            </div>
                            --}}
                        </div>
                    </div>
                </div>
            </div>

            @if($diagnosis->resultDisease)
            <div class="card">
                <div class="card-header"><span class="card-title">Informasi penyakit</span></div>
                <div class="card-body">
                    @if($diagnosis->resultDisease->description)
                    <div style="margin-bottom:12px;">
                        <div style="font-size:10px;color:#aaa;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Deskripsi</div>
                        <div style="font-size:12.5px;color:#444;line-height:1.6;">{{ $diagnosis->resultDisease->description }}</div>
                    </div>
                    @endif
                    @if($diagnosis->resultDisease->cause)
                    <div style="margin-bottom:12px;">
                        <div style="font-size:10px;color:#aaa;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Penyebab</div>
                        <div style="font-size:12.5px;color:#444;font-style:italic;">{{ $diagnosis->resultDisease->cause }}</div>
                    </div>
                    @endif
                    @if($diagnosis->resultDisease->treatment)
                    <div style="padding:11px 13px;background:#FFF8E8;border-left:2.5px solid #BA7517;border-radius:0 7px 7px 0;">
                        <div style="font-size:10px;color:#BA7517;font-weight:500;margin-bottom:4px;letter-spacing:.04em;">REKOMENDASI PENANGANAN</div>
                        <div style="font-size:12px;color:#633806;line-height:1.6;">{{ $diagnosis->resultDisease->treatment }}</div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <span class="card-title">Nilai Certainty Factor semua penyakit</span>
                    <span class="badge badge-gray">{{ $cfResults->count() }} penyakit</span>
                </div>
                <div class="card-body" style="padding:0;">
                    <table style="width:100%;border-collapse:collapse;font-size:12px;">
                        <thead>
                            <tr style="background:#F7F6F2;">
                                <th style="padding:8px 12px;text-align:left;color:#888;font-weight:400;border-bottom:0.5px solid #E8E5DC;font-size:11px;">No</th>
                                <th style="padding:8px 12px;text-align:left;color:#888;font-weight:400;border-bottom:0.5px solid #E8E5DC;font-size:11px;">Penyakit</th>
                                <th style="padding:8px 12px;text-align:center;color:#888;font-weight:400;border-bottom:0.5px solid #E8E5DC;font-size:11px;">CF Pakar</th>
                                <th style="padding:8px 12px;text-align:center;color:#888;font-weight:400;border-bottom:0.5px solid #E8E5DC;font-size:11px;">CF %</th>
                               {{-- 
 <th style="padding:8px 12px;text-align:center;color:#3B6D11;font-weight:400;border-bottom:0.5px solid #E8E5DC;font-size:11px;">ML %</th>--}}
                                <th style="padding:8px 12px;text-align:center;color:#888;font-weight:400;border-bottom:0.5px solid #E8E5DC;font-size:11px;">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cfResults as $i => $r)

                            <tr style="{{ $r['disease_id'] === $diagnosis->result_disease_id ? 'background:#F1F8E9;' : '' }}">
                                <td style="padding:10px 12px;border-bottom:0.5px solid #F0EDE6;color:#aaa;font-size:11px;">{{ $i + 1 }}</td>
                                <td style="padding:10px 12px;border-bottom:0.5px solid #F0EDE6;">
                                    <div style="font-weight:{{ $r['disease_id'] === $diagnosis->result_disease_id ? '500' : '400' }};
                                        color:{{ $r['disease_id'] === $diagnosis->result_disease_id ? '#1C1C1A' : '#555' }};">
                                        {{ $r['disease_name'] }}
                                        @if($r['disease_id'] === $diagnosis->result_disease_id)
                                            <span class="badge badge-success" style="margin-left:4px;font-size:9px;">Hasil</span>
                                        @endif
                                    </div>
                                    <div style="font-size:10px;color:#aaa;">{{ $r['local_name'] }}</div>
                                </td>
                                <td style="padding:10px 12px;border-bottom:0.5px solid #F0EDE6;text-align:center;
                                    font-weight:500;color:{{ $r['cf'] > 0.5 ? '#3B6D11' : '#888' }};">
                                    {{ number_format($r['cf'], 4) }}
                                </td>
                                <td style="padding:10px 12px;border-bottom:0.5px solid #F0EDE6;text-align:center;font-size:11px;color:#666;">
                                    {{ number_format($r['cf'] * 100, 1) }}%
                                </td>
                                <td style="padding:10px 12px;border-bottom:0.5px solid #F0EDE6;text-align:center;font-size:11px;color:#3B6D11;">
                                    @php
                                        $mlProb = 0;
                                        if (isset($diagnosis->ml_probabilities) && isset($r['disease_code'])) {
                                            $mlProb = $diagnosis->ml_probabilities[$r['disease_code']] ?? 0;
                                        }
                                    @endphp
                                    {{ number_format($mlProb * 100, 1) }}%
                                </td>
                                <td style="padding:10px 12px;border-bottom:0.5px solid #F0EDE6;text-align:center;">
                                    <button onclick="toggleDetail('detail-{{ $r['disease_id'] }}')"
                                        id="btn-{{ $r['disease_id'] }}"
                                        style="font-size:10px;padding:3px 10px;border-radius:4px;border:0.5px solid #E8E5DC;
                                        background:#F7F6F2;color:#555;cursor:pointer;font-family:'Inter',sans-serif;transition:all .15s;">
                                        Lihat ▾
                                    </button>
                                </td>
                            </tr>

                            <tr id="detail-{{ $r['disease_id'] }}" style="display:none;">
                                <td colspan="5" style="padding:0;border-bottom:0.5px solid #E8E5DC;">
                                    <div style="background:#FAFAF8;padding:14px 16px;border-left:3px solid #3B6D11;">

                                        <div style="font-size:11px;font-weight:500;color:#1C1C1A;margin-bottom:10px;">
                                            Perhitungan CF: {{ $r['disease_name'] }}
                                        </div>

                                        <div style="font-size:10px;color:#888;margin-bottom:5px;">
                                            Langkah 1: Hitung CF(H,e) = (MB - MD) x probabilitas CNN, per gejala:
                                        </div>
                                        <div style="overflow-x:auto;margin-bottom:12px;">
                                            <table style="width:100%;border-collapse:collapse;font-size:11px;min-width:400px;">
                                                <thead>
                                                    <tr style="background:#F0EDE6;">
                                                        <th style="padding:5px 8px;text-align:left;color:#555;font-weight:500;border:0.5px solid #E8E5DC;">Gejala</th>
                                                        <th style="padding:5px 8px;text-align:center;color:#555;font-weight:500;border:0.5px solid #E8E5DC;">MB</th>
                                                        <th style="padding:5px 8px;text-align:center;color:#555;font-weight:500;border:0.5px solid #E8E5DC;">MD</th>
                                                        <th style="padding:5px 8px;text-align:center;color:#555;font-weight:500;border:0.5px solid #E8E5DC;">CF(H,E)</th>
                                                        <th style="padding:5px 8px;text-align:center;color:#3B6D11;font-weight:500;border:0.5px solid #E8E5DC;">CF(E,e) CNN</th>
                                                        <th style="padding:5px 8px;text-align:center;color:#555;font-weight:500;border:0.5px solid #E8E5DC;">CF(H,e)</th>
                                                        <th style="padding:5px 8px;text-align:center;color:#555;font-weight:500;border:0.5px solid #E8E5DC;">Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if(isset($r['step_details']) && count($r['step_details']) > 0)
                                                        @foreach($r['step_details'] as $sd)
                                                        <tr style="background:{{ $sd['included'] ? '#F1F8E9' : '#fff' }};">
                                                            <td style="padding:5px 8px;border:0.5px solid #E8E5DC;">
                                                                <span style="background:#EEF3E4;color:#27500A;font-size:9px;
                                                                    padding:1px 5px;border-radius:3px;font-weight:500;margin-right:4px;">
                                                                    {{ $sd['symptom_code'] }}
                                                                </span>
                                                                {{ $sd['symptom_name'] }}
                                                            </td>
                                                            <td style="padding:5px 8px;text-align:center;border:0.5px solid #E8E5DC;">{{ $sd['mb'] }}</td>
                                                            <td style="padding:5px 8px;text-align:center;border:0.5px solid #E8E5DC;">{{ $sd['md'] }}</td>
                                                            <td style="padding:5px 8px;text-align:center;border:0.5px solid #E8E5DC;color:#888;">
                                                                {{ number_format($sd['cf_pakar'], 4) }}
                                                            </td>
                                                            <td style="padding:5px 8px;text-align:center;border:0.5px solid #E8E5DC;color:#3B6D11;">
                                                                {{ number_format($sd['ml_prob'], 4) }}
                                                            </td>
                                                            <td style="padding:5px 8px;text-align:center;border:0.5px solid #E8E5DC;font-weight:500;
                                                                color:{{ $sd['cf_single'] > 0.1 ? '#3B6D11' : ($sd['cf_single'] < 0 ? '#A32D2D' : '#888') }};">
                                                                {{ number_format($sd['cf_single'], 4) }}
                                                            </td>
                                                            <td style="padding:5px 8px;text-align:center;border:0.5px solid #E8E5DC;font-size:10px;">
                                                                @if($sd['included'])
                                                                    <span style="color:#3B6D11;">✓ Digunakan</span>
                                                                @elseif($sd['cf_single'] < 0)
                                                                    <span style="color:#A32D2D;">✗ Negatif (ditolak)</span>
                                                                @else
                                                                    <span style="color:#aaa;">✗ CF ≤ 0.1 (diabaikan)</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="7" style="padding:10px;text-align:center;color:#aaa;font-style:italic;border:0.5px solid #E8E5DC;">
                                                                Tidak ada gejala yang terdeteksi untuk penyakit ini
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>

                                        @if(isset($r['combination_steps']) && count($r['combination_steps']) > 0)
                                        <div style="font-size:10px;color:#888;margin-bottom:5px;">
                                            Langkah 2: Kombinasi CF ({{ $r['gejala_dipakai'] ?? 0 }} gejala terkuat,
                                            rumus: CF_gabungan = CF1 + CF2 x (1 - CF1)):
                                        </div>
                                        <div style="background:#fff;border:0.5px solid #E8E5DC;border-radius:6px;padding:10px 12px;">
                                            @foreach($r['combination_steps'] as $step)
                                            <div style="font-family:'Courier New',monospace;font-size:11px;color:#1C1C1A;padding:2px 0;
                                                {{ $loop->last ? 'font-weight:bold;color:#3B6D11;border-top:0.5px dashed #C8DFA8;margin-top:6px;padding-top:8px;' : '' }}">
                                                {{ $step }}
                                            </div>
                                            @endforeach
                                            <div style="margin-top:8px;padding:6px 8px;background:#EAF3DE;border-radius:4px;
                                                font-size:11px;color:#27500A;font-weight:500;">
                                                CF Final {{ $r['disease_name'] }} =
                                                {{ number_format($r['cf'], 4) }}
                                                ({{ number_format($r['cf'] * 100, 1) }}%)
                                            </div>
                                        </div>
                                        @else
                                        <div style="padding:8px 10px;background:#F7F6F2;border-radius:6px;font-size:11px;color:#aaa;font-style:italic;">
                                            Tidak ada gejala dengan CF > 0.1. Nilai CF akhir = 0.
                                        </div>
                                        @endif

                                    </div>
                                </td>
                            </tr>

                            @endforeach
                        </tbody>
                    </table>

                    <div style="padding:14px 16px;border-top:0.5px solid #F0EDE6;">
                        <div style="font-size:10px;color:#888;margin-bottom:10px;text-transform:uppercase;letter-spacing:.05em;">
                            Perbandingan visual
                        </div>
                        @foreach($cfResults as $r)
                        <div style="margin-bottom:8px;">
                            <div style="display:flex;justify-content:space-between;font-size:11px;margin-bottom:3px;">
                                <span style="color:{{ $r['cf'] > 0.5 ? '#1C1C1A' : '#888' }};">{{ $r['disease_name'] }}</span>
                                <span style="font-weight:{{ $r['cf'] > 0.5 ? '500' : '400' }};
                                    color:{{ $r['cf'] > 0.5 ? '#3B6D11' : '#aaa' }};">
                                    {{ number_format($r['cf'], 4) }}
                                </span>
                            </div>
                            <div class="cf-bar-track">
                                <div class="cf-bar-fill {{ $r['cf'] > 0.5 ? '' : 'dim' }}"
                                    style="width:{{ max($r['cf'] * 100, 0) }}%;"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                </div>
            </div>

        </div>
    </div>

@endif

<style>
.detail-btn-active {
    background: #1C1C1A !important;
    color: #F0EDE6 !important;
    border-color: #1C1C1A !important;
}
</style>

<script>
function toggleDetail(id) {
    const row = document.getElementById(id);
    const diseaseId = id.replace('detail-', '');
    const btn = document.getElementById('btn-' + diseaseId);
    if (row.style.display === 'none') {
        row.style.display = 'table-row';
        btn.textContent = 'Tutup ▴';
        btn.classList.add('detail-btn-active');
    } else {
        row.style.display = 'none';
        btn.textContent = 'Lihat ▾';
        btn.classList.remove('detail-btn-active');
    }
}
</script>
@endsection