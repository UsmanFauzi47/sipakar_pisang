@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('subtitle', 'Ubah data pengguna')
@section('topbar-action')
    <a href="{{ route('user.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
@endsection

@section('content')
<div style="max-width:560px;">
    <div class="card">
        <div class="card-header"><span class="card-title">Edit Pengguna: {{ $user->name }}</span></div>
        <div class="card-body">
            <form action="{{ route('user.update', $user->id) }}" method="POST">
                @csrf @method('PUT')

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;">
                    @error('name') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;">
                    @error('email') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Password Baru <span style="color:#aaa;font-weight:400;">(kosongkan jika tidak ingin mengubah)</span></label>
                    <input type="password" name="password"
                           style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;">
                    @error('password') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation"
                           style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;">
                </div>

                <div style="margin-bottom:18px;">
                    <label style="font-size:11px;font-weight:500;color:#555;display:block;margin-bottom:4px;">Role</label>
                    <select name="role" required
                            style="width:100%;padding:8px 12px;border:0.5px solid #E8E5DC;border-radius:6px;font-size:12px;font-family:'Inter',sans-serif;box-sizing:border-box;background:#fff;">
                        <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-green" style="width:100%;justify-content:center;padding:10px;">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection