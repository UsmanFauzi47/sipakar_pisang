@extends('layouts.app')
@section('title', 'Data gejala')
@section('subtitle', 'Daftar gejala visual dalam sistem pakar')
@section('topbar-action')
    <a href="{{ route('symptom.create') }}" class="btn btn-primary btn-sm">+ Tambah gejala</a>
@endsection

@section('content')
<div class="card">
    <table>
        <thead>
            <tr><th>Kode</th><th>Nama gejala</th><th>Indikasi</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($symptoms as $s)
            <tr>
                <td><span class="badge badge-gray">{{ $s->code }}</span></td>
                <td style="font-weight:500;">{{ $s->name }}</td>
                <td style="font-size:11px;color:#888;max-width:300px;">{{ $s->indication ?? '-' }}</td>
                <td>
                    <a href="{{ route('symptom.edit', $s->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                    <form action="{{ route('symptom.destroy', $s->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus gejala ini?')">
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