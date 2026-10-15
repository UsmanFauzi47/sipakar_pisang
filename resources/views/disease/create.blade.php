@extends('layouts.app')
@section('title', 'Tambah Penyakit')
@section('subtitle', 'Tambah data penyakit baru')
@section('topbar-action')
    <a href="{{ route('disease.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
@endsection

@section('content')
<div style="max-width:560px;">
    <div class="card">
        <div class="card-header"><span class="card-title">Form Tambah Penyakit</span></div>
        <div class="card-body">
            <form action="{{ route('disease.store') }}" method="POST">
                @csrf

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Kode Penyakit</label>
                    <input type="text" name="code" value="{{ old('code') }}" required placeholder="P1, P2, dst."
                           style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;">
                    @error('code') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Nama Penyakit</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Black Sigatoka"
                           style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;">
                    @error('name') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Nama Lokal</label>
                    <input type="text" name="local_name" value="{{ old('local_name') }}" required placeholder="Bercak Daun Hitam"
                           style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;">
                    @error('local_name') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Deskripsi <span style="color:#aaa;font-weight:400;">(opsional)</span></label>
                    <textarea name="description" rows="3" placeholder="Deskripsi singkat tentang penyakit"
                              style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;resize:vertical;">{{ old('description') }}</textarea>
                    @error('description') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-green" style="width:100%;justify-content:center;padding:10px;">
                    Simpan Penyakit
                </button>
            </form>
        </div>
    </div>
</div>
@endsection