@extends('layouts.master')

@section('content')
  <main class="main-content">
    <h1>Edit Posts</h1>

    <form action="{{ route('posts.update', $post->id) }}" method="POST">

      @csrf
      @method('PUT')

      <input type="text" name="title" class="search-bar" value="{{ $post->title }}">
      <br><br>
      <input type="text" name="tag" class="search-bar" placeholder="Tag" value="{{ $post->tag }}">
      <br><br>

      <textarea name="content" class="description">{{ $post->content }}</textarea>

      <br><br>

      <button type="submit" class="btn success" style="padding: 6px 12px; font-size: 13px;">
        Update
      </button>
      <a href="{{ route('posts.index') }}" class="btn danger" style="padding: 6px 12px; font-size: 13px;">Cancel</a>
    </form>
  </main>
@endsection