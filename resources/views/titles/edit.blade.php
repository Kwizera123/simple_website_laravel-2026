@extends('layouts.app')
@section('content')

  <h1>Edit Title</h1>
  <form action="{{ route('titles.update', $title->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $title->title }}" style=" width: 500px" placeholder="Title">

    <button type="submit">
      Update
    </button>
    <a href="{{ route('titles.index') }}" class="btn btn-secondary">Back to Titles</a>
  </form>
@endsection