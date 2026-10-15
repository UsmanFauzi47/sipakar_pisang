@extends('layouts.app')
@section('title', 'Knowledge base')
@section('subtitle', 'Nilai MB dan MD per gejala dan penyakit')
@section('content')

{{-- TABEL MB --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <span class="card-title">Tabel nilai MB (Measure of Belief)</span>
        <span class="badge badge-gray">Skala 0.0 - 0.9</span>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th style="min-width:40px;">Kode</th>
                    <th style="min-width:180px;">Gejala</th>
                    @foreach($diseases as $d)
                    <th style="text-align:center;min-width:70px;">
                        {{ $d->code }}<br>
                        <span style="font-size:9px;color:#aaa;font-weight:400;text-transform:none;">{{ $d->local_name }}</span>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($symptoms as $s)
                <tr>
                    <td><span class="badge badge-gray">{{ $s->code }}</span></td>
                    <td style="font-size:12px;">{{ $s->name }}</td>
                    @foreach($diseases as $d)
                        @php $kbItem = $kb->get($d->id)?->firstWhere('symptom_id', $s->id); @endphp
                        <td style="text-align:center;">
                            <form action="{{ route('kb.update', [$d->id, $s->id]) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="number" name="mb" value="{{ $kbItem?->mb ?? 0.0 }}"
                                    min="0" max="0.9" step="0.1"
                                    style="width:55px;text-align:center;padding:4px 6px;font-size:12px;border:0.5px solid #E8E5DC;border-radius:5px;background:#fff;"
                                    onchange="if(confirm('Yakin ubah nilai ini?')) this.form.submit(); else this.value=this.defaultValue;">
                            </form>
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="padding:12px 16px;font-size:11px;color:#aaa;border-top:0.5px solid #E8E5DC;">
        Nilai MB diubah langsung — perubahan otomatis tersimpan setelah konfirmasi.
    </div>
</div>

{{-- TABEL MD --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">Tabel nilai MD (Measure of Disbelief)</span>
        <span class="badge badge-gray">Skala 0.0 - 0.9</span>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th style="min-width:40px;">Kode</th>
                    <th style="min-width:180px;">Gejala</th>
                    @foreach($diseases as $d)
                    <th style="text-align:center;min-width:70px;">
                        {{ $d->code }}<br>
                        <span style="font-size:9px;color:#aaa;font-weight:400;text-transform:none;">{{ $d->local_name }}</span>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($symptoms as $s)
                <tr>
                    <td><span class="badge badge-gray">{{ $s->code }}</span></td>
                    <td style="font-size:12px;">{{ $s->name }}</td>
                    @foreach($diseases as $d)
                        @php $kbItem = $kb->get($d->id)?->firstWhere('symptom_id', $s->id); @endphp
                        <td style="text-align:center;">
                            <form action="{{ route('kb.update', [$d->id, $s->id]) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="number" name="md" value="{{ $kbItem?->md ?? 0.0 }}"
                                    min="0" max="0.9" step="0.1"
                                    style="width:55px;text-align:center;padding:4px 6px;font-size:12px;border:0.5px solid #E8E5DC;border-radius:5px;background:#fff;"
                                    onchange="if(confirm('Yakin ubah nilai ini?')) this.form.submit(); else this.value=this.defaultValue;">
                            </form>
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="padding:12px 16px;font-size:11px;color:#aaa;border-top:0.5px solid #E8E5DC;">
        Nilai MD diubah langsung — perubahan otomatis tersimpan setelah konfirmasi.
    </div>
</div>

@endsection