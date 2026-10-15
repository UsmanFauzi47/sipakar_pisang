@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('subtitle', 'Tambah data pengguna baru')
@section('topbar-action')
    <a href="{{ route('user.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
@endsection

@section('content')
<div style="max-width:560px;">
    <div class="card">
        <div class="card-header"><span class="card-title">Form Tambah Pengguna</span></div>
        <div class="card-body">
            <form action="{{ route('user.store') }}" method="POST">
                @csrf

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;">
                    @error('name') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;">
                    @error('email') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Password</label>
                    <input type="password" name="password" required
                           style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;">
                    @error('password') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required
                           style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;">
                </div>

                <div style="margin-bottom:18px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Role</label>
                    <select name="role" required
                            style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;background:#fff;">
                        <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-green" style="width:100%;justify-content:center;padding:10px;">
                    Simpan Pengguna
                </button>
            </form>
        </div>
    </div>
</div>
@endsection