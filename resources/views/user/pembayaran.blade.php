@extends('user.layout', ['title' => 'Pembayaran Virtual Account'])

@section('content')
<section class="hero" style="grid-template-columns: 1fr;">
    <div class="hero-copy">
        <div class="eyebrow">Metode Pembayaran</div>
        <h1>Virtual <span class="red">Account</span></h1>
        <p class="lead">Pilih bank, salin nomor virtual account, lalu lakukan pembayaran sesuai nominal tagihan. Halaman ini dibuat untuk pengunjung/user, bukan panel admin.</p>
    </div>
</section>

<section class="grid">
    <div class="stat"><div class="label">Nominal Tagihan</div><div class="value">Rp {{ number_format($jumlah, 0, ',', '.') }}</div></div>
    <div class="stat"><div class="label">Kode Komunitas</div><div class="value">C19</div></div>
    <div class="stat"><div class="label">Status Pembayaran</div><div class="value">Aktif</div></div>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Pilih Bank</h2>
        <span class="label">Mandiri, BCA, atau BRI</span>
    </div>
    <div class="pay-grid">
        @foreach ($virtualAccounts as $va)
            <div class="pay-card">
                <div class="bank-line" style="background: {{ $va['color'] }}"></div>
                <div class="label">Virtual Account</div>
                <h2>{{ $va['bank'] }}</h2>
                <div class="va">{{ $va['number'] }}</div>
                <div class="label">Kode bank: {{ $va['code'] }}</div>
            </div>
        @endforeach
    </div>
</section>

<section class="panel">
    <div class="panel-head"><h2>Cara Bayar</h2></div>
    <ol class="steps">
        <li>Buka mobile banking atau ATM sesuai bank yang dipilih.</li>
        <li>Pilih menu pembayaran atau transfer Virtual Account.</li>
        <li>Masukkan nomor VA KBGC C'19.</li>
        <li>Cek nama dan nominal, lalu konfirmasi pembayaran.</li>
        <li>Simpan bukti pembayaran untuk ditunjukkan ke pengurus bila diperlukan.</li>
    </ol>
</section>
@endsection
