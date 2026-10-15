@extends('layouts.app')
@section('title', 'Data Pengguna')
@section('subtitle', 'Kelola data pengguna sistem')
@section('topbar-action')
    <a href="{{ route('user.create') }}" class="btn btn-green btn-sm">+ Tambah pengguna</a>
@endsection

@section('content')

@if(session('success'))
<div style="background:#EAF3DE;border:1px solid #3B6D11;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:12px;color:#27500A;">
    ✓ {{ session('success') }}
</div>
@endif

@if(session('error'))
<div style="background:#FFF3CD;border:1px solid #FFCA2C;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:12px;color:#856404;">
    ⚠ {{ session('error') }}
</div>
@endif

<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Pengguna</span>
        <span class="badge badge-gray">{{ $users->total() }} data</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $i => $user)
            <tr>
                <td style="color:#aaa;font-size:11px;">{{ $users->firstItem() + $i }}</td>
                <td>
                    <div style="font-weight:500;">{{ $user->name }}</div>
                </td>
                <td style="font-size:12px;color:#666;">{{ $user->email }}</td>
                <td>
                    <span class="badge {{ $user->role === 'admin' ? 'badge-success' : 'badge-gray' }}">
                        {{ $user->role }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('user.edit', $user->id) }}"
                           style="font-size:10px;padding:3px 10px;border-radius:4px;border:0.5px solid #E8E5DC;
                           background:#F7F6F2;color:#555;text-decoration:none;">Edit</a>
                        @if($user->id !== auth()->id())
                        <form action="{{ route('user.destroy', $user->id) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus pengguna {{ $user->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    style="font-size:10px;padding:3px 10px;border-radius:4px;border:0.5px solid #E8B4B4;
                                    background:#FFF5F5;color:#A32D2D;cursor:pointer;font-family:'Inter',sans-serif;">Hapus</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;color:#aaa;padding:20px;">Belum ada data pengguna</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($users->hasPages())
    <div style="padding:12px 16px;">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection