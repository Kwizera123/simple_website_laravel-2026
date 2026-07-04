@extends('layouts.app')
@section('content')
  <h1>Create Title</h1>

  <form action="{{ route('titles.store') }}" method="POST">

    @csrf

    <input type="text" name="title" placeholder="Title">

    <br><br>

    {{-- <textarea name="content"></textarea> --}}

    <br><br>

    <button type="submit">
      Save
    </button>

  </form>
@endsection