@extends('layouts.admin')

@section('content')
    <h1 class="mb-6 text-3xl font-bold">
        Edit Election
    </h1>

    <form action="{{ route('admin.elections.update', $election) }}" method="POST">

        @csrf
        @method('PUT')

        @include('admin.elections._form')

    </form>
@endsection
