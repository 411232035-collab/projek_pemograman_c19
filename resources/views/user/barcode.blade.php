@extends('user.layout', ['title' => 'Barcode Anggota'])

@section('content')
<section class="hero" style="grid-template-columns: 1fr;">
    <div class="hero-copy">
        <div class="eyebrow">Menu Barcode</div>
        <h1>Barcode <span class="red">C19</span></h1>
        <p class="lead">Gunakan barcode ini sebagai identitas pengunjung/anggota KBGC C'19 saat validasi pembayaran atau kegiatan.</p>
    </div>
</section>

<section class="panel barcode-wrap">
    <div class="barcode-box">
        <strong>{{ $memberCode }}</strong>
        <div class="bars">
            @foreach ([3,1,5,2,4,1,2,6,1,5,2,3,1,4,6,2,1,5,3,2,4,1,6,2] as $width)
                <span style="--w: {{ $width }}px"></span>
            @endforeach
        </div>
        <div>{{ $barcodeNumber }}</div>
    </div>
    <div>
        <div class="qr">
            @for ($i = 0; $i < 81; $i++)
                <i></i>
            @endfor
        </div>
        <div style="text-align:center; margin-top:14px;" class="label">Scan QR/Barcode C19 untuk akses cepat data pengunjung.</div>
    </div>
</section>
@endsection
