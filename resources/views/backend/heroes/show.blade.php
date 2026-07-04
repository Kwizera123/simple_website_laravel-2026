@extends('layouts.master')
@section('content')
  <main class="main-content">
    <div class="welcome-hero">
      <br>
      <h1 style="color:#111844;"> Hero Details</h1>
      <span class=" card-tag">{{ $hero->link }}</span>
      <h2>{{ $hero->title }}</h2>
      <p>{{ $hero->content }}</p>
      <h6>
        <span class="created-at">Posted At: </span>{{ $hero->created_at }}
      </h6>
      <h6>
        <span class="updated-at">Updated At: </span>{{ $hero->updated_at }}
      </h6>
    </div>
    <a href="{{ route('heroes.edit', $hero->id) }}" class="btn" style="padding: 6px 12px; font-size: 13px;">Edit
      Hero</a>
    <a href="{{ route('heroes.index') }}" class="btn danger" style="padding: 6px 12px; font-size: 13px;">Cancel</a>
  </main>
@endsection