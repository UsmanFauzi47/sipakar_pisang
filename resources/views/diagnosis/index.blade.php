@extends('layouts.app')
@section('title', 'Diagnosa penyakit')
@section('subtitle', 'Upload citra daun pisang untuk dianalisis')

@section('content')
<div style="display:flex;gap:8px;margin-bottom:16px;">
    <a href="{{ route('diagnosis.index') }}" style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:500;border:0.5px solid #1C1C1A;background:#1C1C1A;color:#F0EDE6;text-decoration:none;">Upload baru</a>
    <a href="{{ route('diagnosis.riwayat') }}" style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:500;border:0.5px solid #E8E5DC;background:#FDFCF8;color:#555;text-decoration:none;">Lihat riwayat</a>
</div>

<div class="grid-2">
    <div>
        <div class="card">
            <div class="card-header">
                <span class="card-title">Upload citra daun</span>
                <span class="badge badge-success">ML + CF</span>
            </div>
            <div class="card-body">
                <form action="{{ route('diagnosis.store') }}" method="POST" enctype="multipart/form-data" id="diagnosis-form">
                    @csrf
                    <div style="border:1.5px dashed #C8C4B8;border-radius:10px;padding:28px 16px;text-align:center;cursor:pointer;background:#FAF9F5;transition:border-color .2s;margin-bottom:12px;" id="drop-zone" onclick="document.getElementById('img-input').click()">
                        <div style="width:44px;height:44px;background:#EEF3E4;border-radius:9px;margin:0 auto 10px;display:flex;align-items:center;justify-content:center;">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <rect x="1" y="5" width="18" height="12" rx="2" stroke="#3B6D11" stroke-width="1.4"/>
                                <path d="M10 9L10 14M7.5 11.5L10 9L12.5 11.5" stroke="#3B6D11" stroke-width="1.4" stroke-linecap="round"/>
                                <circle cx="14" cy="3" r="1.8" stroke="#3B6D11" stroke-width="1.2"/>
                                <path d="M6 3H11.5" stroke="#3B6D11" stroke-width="1.2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div id="drop-text">
                            <div style="font-size:13px;font-weight:500;color:#1C1C1A;margin-bottom:3px;">Klik untuk pilih gambar</div>
                            <div style="font-size:11px;color:#aaa;">JPG, PNG - maksimal 5MB</div>
                        </div>
                        <div id="file-preview" style="display:none;">
                            <div style="font-size:13px;font-weight:500;color:#3B6D11;" id="file-name"></div>
                            <div style="font-size:11px;color:#aaa;" id="file-size"></div>
                        </div>
                    </div>
                    <input type="file" id="img-input" name="image" accept="image/jpg,image/jpeg,image/png" style="display:none;" required>
                    @error('image')
                        <div class="form-error" style="margin-bottom:8px;">{{ $message }}</div>
                    @enderror
                    <button type="submit" class="btn btn-green" style="width:100%;justify-content:center;padding:10px;" id="submit-btn" disabled>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" style="width:14px;height:14px;">
                            <path d="M7 1L13 7L7 13M1 7H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        Proses diagnosa
                    </button>
                    <div id="loading-bar" style="display:none;margin-top:10px;background:#FDFCF8;border:0.5px solid #E8E5DC;border-radius:8px;padding:11px 13px;">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:7px;">
                            <div style="width:13px;height:13px;border:2px solid rgba(59,109,17,.2);border-top-color:#3B6D11;border-radius:50%;animation:spin .8s linear infinite;flex-shrink:0;"></div>
                            <span style="font-size:11px;color:#3B6D11;font-weight:500;">Sedang memproses gambar...</span>
                        </div>
                        <div style="background:#EEF3E4;border-radius:3px;height:4px;overflow:hidden;">
                            <div style="height:100%;background:#3B6D11;border-radius:3px;animation:progress 3s ease forwards;"></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- PRIORITY 4.2 — Tips upload foto --}}
        <div class="card" style="margin-top:14px;">
            <div class="card-header">
                <span class="card-title">💡 Tips foto yang baik</span>
            </div>
            <div class="card-body" style="padding:14px 16px;">
                <div style="font-size:11.5px;color:#666;line-height:1.6;margin-bottom:10px;">
                    Untuk hasil diagnosa yang lebih akurat, perhatikan beberapa tips berikut saat mengambil foto daun pisang:
                </div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <div style="display:flex;gap:9px;align-items:flex-start;padding:8px 10px;background:#F7F6F2;border-radius:6px;">
                        <span style="color:#3B6D11;font-weight:600;font-size:12px;flex-shrink:0;">✓</span>
                        <div>
                            <div style="font-size:11.5px;font-weight:500;color:#1C1C1A;margin-bottom:2px;">Pencahayaan cukup</div>
                            <div style="font-size:10.5px;color:#888;line-height:1.5;">Ambil foto saat siang hari atau di area dengan cahaya terang dan merata. Hindari bayangan atau backlight.</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:9px;align-items:flex-start;padding:8px 10px;background:#F7F6F2;border-radius:6px;">
                        <span style="color:#3B6D11;font-weight:600;font-size:12px;flex-shrink:0;">✓</span>
                        <div>
                            <div style="font-size:11.5px;font-weight:500;color:#1C1C1A;margin-bottom:2px;">Fokus jelas pada daun</div>
                            <div style="font-size:10.5px;color:#888;line-height:1.5;">Pastikan daun tidak blur. Ambil dari jarak dekat agar detail bercak atau gejala terlihat jelas.</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:9px;align-items:flex-start;padding:8px 10px;background:#F7F6F2;border-radius:6px;">
                        <span style="color:#3B6D11;font-weight:600;font-size:12px;flex-shrink:0;">✓</span>
                        <div>
                            <div style="font-size:11.5px;font-weight:500;color:#1C1C1A;margin-bottom:2px;">Daun mengisi frame</div>
                            <div style="font-size:10.5px;color:#888;line-height:1.5;">Foto sebagian besar area daun. Hindari banyak background atau objek lain yang mengganggu.</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:9px;align-items:flex-start;padding:8px 10px;background:#F7F6F2;border-radius:6px;">
                        <span style="color:#3B6D11;font-weight:600;font-size:12px;flex-shrink:0;">✓</span>
                        <div>
                            <div style="font-size:11.5px;font-weight:500;color:#1C1C1A;margin-bottom:2px;">Satu daun per foto</div>
                            <div style="font-size:10.5px;color:#888;line-height:1.5;">Untuk akurasi maksimal, foto satu daun sekaligus bukan seluruh pohon. Daun yang paling menunjukkan gejala.</div>
                        </div>
                    </div>
                </div>
                <div style="margin-top:10px;padding:9px 11px;background:#FFF8E8;border-left:2px solid #BA7517;border-radius:0 6px 6px 0;">
                    <div style="font-size:10.5px;color:#633806;line-height:1.55;">
                        <strong style="color:#854F0B;">Catatan:</strong> Sistem dilatih pada dataset daun pisang. Gambar non-daun pisang atau kualitas rendah dapat menurunkan akurasi diagnosa.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div class="grid-2" style="margin-bottom:14px;">
            <div class="stat-card">
                <div class="stat-label">Total diagnosa</div>
                <div class="stat-value">{{ \App\Models\Diagnosis::count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Akurasi model</div>
                <div class="stat-value">95%</div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><span class="card-title">Diagnosa terbaru</span></div>
            <table>
                <thead>
                    <tr><th>Hasil</th><th>CF</th><th>Keyakinan</th></tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Diagnosis::with('resultDisease')->latest()->take(5)->get() as $d)
                    <tr>
                        <td>
                            <a href="{{ route('diagnosis.show', $d->id) }}" style="text-decoration:none;">
                                <div style="font-weight:500;color:#1C1C1A;">{{ $d->resultDisease?->name ?? '-' }}</div>
                                <div style="font-size:10px;color:#aaa;">{{ $d->resultDisease?->local_name }}</div>
                            </a>
                        </td>
                        <td style="font-weight:500;font-size:12px;">{{ $d->cf_value ? number_format($d->cf_value, 2) : '-' }}</td>
                        <td>
                            @php $cf = $d->cf_value;
                                if ($cf >= 0.8) { $l='Sangat Yakin'; $c='badge-success'; }
                                elseif ($cf >= 0.6) { $l='Yakin'; $c='badge-success'; }
                                elseif ($cf >= 0.4) { $l='Cukup Yakin'; $c='badge-warning'; }
                                else { $l='-'; $c='badge-gray'; }
                            @endphp
                            <span class="badge {{ $c }}">{{ $l }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;color:#aaa;padding:20px;">Belum ada diagnosa</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
@keyframes spin{to{transform:rotate(360deg);}}
@keyframes progress{from{width:0%}to{width:90%}}
</style>

<script>
const input = document.getElementById('img-input');
const dropZone = document.getElementById('drop-zone');
const submitBtn = document.getElementById('submit-btn');

input.addEventListener('change', function() {
    if (this.files.length > 0) {
        const f = this.files[0];
        document.getElementById('drop-text').style.display = 'none';
        document.getElementById('file-preview').style.display = 'block';
        document.getElementById('file-name').textContent = f.name;
        document.getElementById('file-size').textContent = (f.size / 1024).toFixed(1) + ' KB · siap diproses';
        dropZone.style.borderColor = '#3B6D11';
        dropZone.style.borderStyle = 'solid';
        submitBtn.disabled = false;
    }
});

document.getElementById('diagnosis-form').addEventListener('submit', function() {
    submitBtn.style.display = 'none';
    document.getElementById('loading-bar').style.display = 'block';
});
</script>
@endsection