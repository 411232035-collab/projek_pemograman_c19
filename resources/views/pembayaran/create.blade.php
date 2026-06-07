@extends('layouts.app', ['title' => 'Tambah Pembayaran', 'heading' => 'Tambah Pembayaran'])

@section('content')
<section class="panel">
    <form method="post" action="{{ route('pembayaran.store') }}">
        @include('pembayaran.form')
    </form>
</section>
<section class="panel">
    <div class="panel-head">
        <div>
            <h2>Buat Tagihan Massal</h2>
            <div class="muted">Buat pembayaran untuk semua anggota sekaligus.</div>
        </div>
    </div>
    <form method="post" action="{{ route('pembayaran.auto-create') }}" class="form-grid">
        @csrf
        <div class="field"><label>Jumlah</label><input name="jumlah" type="number" min="0" step="1000" value="50000"></div>
        <div class="field"><label>Bulan</label><select name="bulan">@foreach ($bulan as $b)<option value="{{ $b }}">{{ $b }}</option>@endforeach</select></div>
        <div class="field"><label>Tahun</label><select name="tahun">@foreach ($tahun as $t)<option value="{{ $t }}" @selected($t == date('Y'))>{{ $t }}</option>@endforeach</select></div>
        <div class="field"><label>Status</label><select name="status"><option value="belum_lunas">Belum lunas</option><option value="lunas">Lunas</option><option value="terlambat">Terlambat</option></select></div>
        <div class="actions full"><button class="btn secondary" type="submit">Buat Massal</button></div>
    </form>
</section>
@endsection
