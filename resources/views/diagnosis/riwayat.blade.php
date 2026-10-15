@extends('layouts.app')
@section('title', 'Riwayat diagnosa')
@section('subtitle', 'Semua hasil diagnosa sebelumnya')
@section('topbar-action')
    <a href="{{ route('diagnosis.index') }}" class="btn btn-green btn-sm">+ Diagnosa baru</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar riwayat</span>
        <span class="badge badge-gray">{{ $diagnoses->total() }} data</span>
    </div>
    <table>
        <thead>
            <tr><th>#</th><th>Gambar</th><th>Hasil diagnosa</th><th>CF</th><th>Keyakinan</th><th>Tanggal</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse($diagnoses as $d)
            <tr>
                <td style="color:#aaa;font-size:11px;">{{ $d->id }}</td>
                <td>
                    <img src="{{ asset($d->image_path) }}"
                        style="width:44px;height:34px;object-fit:cover;border-radius:5px;border:0.5px solid #E8E5DC;">
                </td>
                <td>
                    <div style="font-weight:500;">{{ $d->resultDisease?->name ?? '-' }}</div>
                    <div style="font-size:10px;color:#aaa;">{{ $d->resultDisease?->local_name }}</div>
                </td>
                <td style="font-weight:500;">{{ $d->cf_value ? number_format($d->cf_value, 4) : '-' }}</td>
                <td>
                    @php
                        $cf = $d->cf_value;
                        if ($cf >= 0.8) { $l='Sangat Yakin'; $c='badge-success'; }
                        elseif ($cf >= 0.6) { $l='Yakin'; $c='badge-success'; }
                        elseif ($cf >= 0.4) { $l='Cukup Yakin'; $c='badge-warning'; }
                        else { $l='-'; $c='badge-gray'; }
                    @endphp
                    <span class="badge {{ $c }}">{{ $l }}</span>
                </td>
                <td style="color:#888;font-size:11px;">{{ $d->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('diagnosis.show', $d->id) }}" class="btn btn-secondary btn-sm">Detail</a>
                    <form action="{{ route('diagnosis.destroy', $d->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:#aaa;padding:28px;">Belum ada data diagnosa</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($diagnoses->hasPages())
    <div style="padding:14px 16px;border-top:0.5px solid #F0EDE6;display:flex;align-items:center;justify-content:space-between;">
        <div style="font-size:11px;color:#888;">
            Menampilkan {{ $diagnoses->firstItem() }}-{{ $diagnoses->lastItem() }} dari {{ $diagnoses->total() }} data
        </div>
        <div style="display:flex;gap:4px;">
            @if($diagnoses->onFirstPage())
                <span style="padding:5px 10px;font-size:11px;color:#ccc;border:0.5px solid #E8E5DC;border-radius:4px;">← Prev</span>
            @else
                <a href="{{ $diagnoses->previousPageUrl() }}" style="padding:5px 10px;font-size:11px;color:#555;border:0.5px solid #E8E5DC;border-radius:4px;text-decoration:none;background:#F7F6F2;">← Prev</a>
            @endif

            @foreach($diagnoses->getUrlRange(1, $diagnoses->lastPage()) as $page => $url)
                @if($page == $diagnoses->currentPage())
                    <span style="padding:5px 10px;font-size:11px;color:#fff;background:#1C1C1A;border-radius:4px;font-weight:500;">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" style="padding:5px 10px;font-size:11px;color:#555;border:0.5px solid #E8E5DC;border-radius:4px;text-decoration:none;background:#F7F6F2;">{{ $page }}</a>
                @endif
            @endforeach

            @if($diagnoses->hasMorePages())
                <a href="{{ $diagnoses->nextPageUrl() }}" style="padding:5px 10px;font-size:11px;color:#555;border:0.5px solid #E8E5DC;border-radius:4px;text-decoration:none;background:#F7F6F2;">Next →</a>
            @else
                <span style="padding:5px 10px;font-size:11px;color:#ccc;border:0.5px solid #E8E5DC;border-radius:4px;">Next →</span>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection