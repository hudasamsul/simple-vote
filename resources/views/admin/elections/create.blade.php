@extends('layouts.admin')

@section('content')
    <h1 class="mb-6 text-3xl font-bold">
        Tambah Election
    </h1>

    <form action="{{ route('admin.elections.store') }}" method="POST">
        @csrf

        @include('admin.elections._form')

    </form>
@endsection
