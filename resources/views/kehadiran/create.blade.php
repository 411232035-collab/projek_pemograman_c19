@extends('layouts.app', ['title' => 'Tambah Kehadiran', 'heading' => 'Tambah Kehadiran'])

@section('content')
<section class="panel">
    <form method="post" action="{{ route('kehadiran.store') }}">
        @include('kehadiran.form')
    </form>
</section>
<section class="panel">
    <div class="panel-head">
        <div>
            <h2>Isi Massal</h2>
            <div class="muted">Buat status kehadiran untuk semua anggota pada tanggal yang sama.</div>
        </div>
    </div>
    <form method="post" action="{{ route('kehadiran.bulk-create') }}" class="form-grid">
        @csrf
        <div class="field"><label>Tanggal</label><input type="date" name="tanggal" value="{{ now()->toDateString() }}"></div>
        <div class="field"><label>Status</label><select name="status"><option value="hadir">Hadir</option><option value="tidak_hadir">Tidak hadir</option><option value="sakit">Sakit</option><option value="izin">Izin</option></select></div>
        <div class="actions full"><button class="btn secondary" type="submit">Buat Massal</button></div>
    </form>
</section>
@endsection
