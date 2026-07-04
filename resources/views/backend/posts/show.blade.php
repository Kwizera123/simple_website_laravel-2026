@extends('layouts.master')
@section('content')
  <main class="main-content">
    <div class="welcome-hero">
      <br>
      <h1 style="color:#111844;"> Post Details</h1>
      <span class=" card-tag">{{ $post->tag }}</span>
      <h2>{{ $post->title }}</h2>
      <p>{{ $post->content }}</p>
      <h6>
        <span class="created-at">Posted At: </span>{{ $post->created_at }}
      </h6>
      <h6>
        <span class="updated-at">Updated At: </span>{{ $post->updated_at }}
      </h6>
    </div>
    <a href="{{ route('posts.edit', $post->id) }}" class="btn" style="padding: 6px 12px; font-size: 13px;">Edit
      Post</a>
    <a href="{{ route('posts.index') }}" class="btn danger" style="padding: 6px 12px; font-size: 13px;">Cancel</a>
  </main>
@endsection