@extends('layouts.app', ['title' => 'Edit Anggota', 'heading' => 'Edit Anggota'])

@section('content')
<section class="panel">
    <form method="post" action="{{ route('anggota.update', $anggota) }}">
        @method('put')
        @include('anggota.form')
    </form>
</section>
@endsection
