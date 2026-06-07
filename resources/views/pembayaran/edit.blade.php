@extends('layouts.app', ['title' => 'Edit Pembayaran', 'heading' => 'Edit Pembayaran'])

@section('content')
<section class="panel">
    <form method="post" action="{{ route('pembayaran.update', $pembayaran) }}">
        @method('put')
        @include('pembayaran.form')
    </form>
</section>
@endsection
