@extends('layouts.app', ['title' => 'Tambah Anggota', 'heading' => 'Tambah Anggota'])

@section('content')
<section class="panel">
    <form method="post" action="{{ route('anggota.store') }}">
        @include('anggota.form')
    </form>
</section>
@endsection
