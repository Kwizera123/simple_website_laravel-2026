@extends('layouts.master')

@section('content')
  <main class="main-content">
    <h1>Edit Hero</h1>

    <form action="{{ route('heroes.update', $hero->id) }}" method="POST">

      @csrf
      @method('PUT')

      <input type="text" name="title" class="search-bar" value="{{ $hero->title }}">
      <br><br>
      <input type="text" name="link" class="search-bar" placeholder="Link" value="{{ $hero->link }}">
      <br><br>

      <textarea name="content" class="description">{{ $hero->content }}</textarea>

      <br><br>

      <button type="submit" class="btn success" style="padding: 6px 12px; font-size: 13px;">
        Update
      </button>
      <a href="{{ route('heroes.index') }}" class="btn danger" style="padding: 6px 12px; font-size: 13px;">Cancel</a>
    </form>
  </main>
@endsection