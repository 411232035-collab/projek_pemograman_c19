@extends('layouts.app', ['title' => 'Data Pembayaran', 'heading' => 'Data Pembayaran'])

@section('content')
<section class="panel">
    <div class="panel-head">
        <form class="actions" method="get">
            <select name="anggota_id">
                <option value="">Semua anggota</option>
                @foreach ($anggota as $a)
                    <option value="{{ $a->id }}" @selected(request('anggota_id') == $a->id)>{{ $a->nama }}</option>
                @endforeach
            </select>
            <select name="bulan"><option value="">Semua bulan</option>@foreach ($bulan as $b)<option value="{{ $b }}" @selected(request('bulan') === $b)>{{ $b }}</option>@endforeach</select>
            <select name="tahun"><option value="">Semua tahun</option>@foreach ($tahun as $t)<option value="{{ $t }}" @selected(request('tahun') == $t)>{{ $t }}</option>@endforeach</select>
            <select name="status"><option value="">Semua status</option><option value="lunas" @selected(request('status') === 'lunas')>Lunas</option><option value="belum_lunas" @selected(request('status') === 'belum_lunas')>Belum lunas</option><option value="terlambat" @selected(request('status') === 'terlambat')>Terlambat</option></select>
            <button class="btn secondary" type="submit">Filter</button>
        </form>
        <div class="actions">
            <a class="btn secondary" href="{{ route('pembayaran.export', request()->query()) }}">Export Excel</a>
            <a class="btn" href="{{ route('pembayaran.create') }}">Tambah Pembayaran</a>
        </div>
    </div>
    <table>
        <thead><tr><th>Anggota</th><th>Periode</th><th>Jumlah</th><th>Tanggal Bayar</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($pembayaran as $item)
            <tr>
                <td>{{ $item->anggota->nama ?? '-' }}</td>
                <td>{{ $item->bulan }} {{ $item->tahun }}</td>
                <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                <td>{{ $item->tanggal_bayar?->format('d/m/Y') }}</td>
                <td><span class="badge {{ $item->status === 'lunas' ? 'ok' : ($item->status === 'terlambat' ? 'danger' : 'warn') }}">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</span></td>
                <td>
                    <div class="actions">
                        <a class="btn small secondary" href="{{ route('pembayaran.show', $item) }}">Detail</a>
                        <a class="btn small secondary" href="{{ route('pembayaran.edit', $item) }}">Edit</a>
                        @if ($item->status !== 'lunas')
                            <form method="post" action="{{ route('pembayaran.mark-lunas', $item) }}">
                                @csrf @method('patch')
                                <button class="btn small" type="submit">Lunas</button>
                            </form>
                        @endif
                        <form method="post" action="{{ route('pembayaran.destroy', $item) }}" onsubmit="return confirm('Hapus pembayaran ini?')">
                            @csrf @method('delete')
                            <button class="btn small danger" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Belum ada data pembayaran.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $pembayaran->links() }}</div>
</section>
@endsection
