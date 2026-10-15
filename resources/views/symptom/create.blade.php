@extends('layouts.app')
@section('title', 'Tambah Gejala')
@section('subtitle', 'Tambah data gejala baru')
@section('topbar-action')
    <a href="{{ route('symptom.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
@endsection

@section('content')
<div style="max-width:560px;">
    <div class="card">
        <div class="card-header"><span class="card-title">Form Tambah Gejala</span></div>
        <div class="card-body">
            <form action="{{ route('symptom.store') }}" method="POST">
                @csrf

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Kode Gejala</label>
                    <input type="text" name="code" value="{{ old('code') }}" required placeholder="G1, G2, dst."
                           style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;">
                    @error('code') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Nama Gejala</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Terdapat bercak kuning pada daun"
                           style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;">
                    @error('name') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Deskripsi <span style="color:#aaa;font-weight:400;">(opsional)</span></label>
                    <textarea name="description" rows="3" placeholder="Penjelasan tambahan tentang gejala"
                              style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;resize:vertical;">{{ old('description') }}</textarea>
                    @error('description') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-green" style="width:100%;justify-content:center;padding:10px;">
                    Simpan Gejala
                </button>
            </form>
        </div>
    </div>
</div>
@endsection