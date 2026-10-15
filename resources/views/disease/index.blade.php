@extends('layouts.app')
@section('title', 'Data penyakit')
@section('subtitle', 'Daftar penyakit dalam sistem pakar')
@section('topbar-action')
    <a href="{{ route('disease.create') }}" class="btn btn-primary btn-sm">+ Tambah penyakit</a>
@endsection

@section('content')
<div class="card">
    <table>
        <thead>
            <tr><th>Kode</th><th>Nama penyakit</th><th>Nama lokal</th><th>Penyebab</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($diseases as $d)
            <tr>
                <td><span class="badge badge-gray">{{ $d->code }}</span></td>
                <td style="font-weight:500;">{{ $d->name }}</td>
                <td style="color:#666;">{{ $d->local_name }}</td>
                <td style="font-size:11px;color:#888;font-style:italic;">{{ $d->cause ?? '-' }}</td>
                <td>
                    <a href="{{ route('disease.edit', $d->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                    <form action="{{ route('disease.destroy', $d->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus penyakit ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection