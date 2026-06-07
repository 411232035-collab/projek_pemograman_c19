@extends('layouts.app', ['title' => 'Edit Kehadiran', 'heading' => 'Edit Kehadiran'])

@section('content')
<section class="panel">
    <form method="post" action="{{ route('kehadiran.update', $kehadiran) }}">
        @method('put')
        @include('kehadiran.form')
    </form>
</section>
@endsection
