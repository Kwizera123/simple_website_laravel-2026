@extends('layouts.master')

@section('content')
  <main class="main-content">
    <h1>Create About Content</h1>
    <div class="welcome-hero">
      <div class="hero-showcase">
        <form action="{{ route('abouts.store') }}" method="POST">

          @csrf

          @if($errors->any())
            <ul>
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          @endif

          <input type="text" name="title" class="search-bar" value="{{ old('title') }}" placeholder="Title">

          <br><br>
          <input type="text" name="image" class="search-bar" value="{{ old('image') }}" placeholder="Image URL">
          <br><br>

          <textarea name="content" class="description"
            placeholder="Type About Page content...">{{ old('content') }}</textarea>

          <br><br>

          <button type="submit" class="btn">
            Save
          </button>
          <a href="{{ route('abouts.index') }}" class="btn danger" style="padding: 6px 12px; font-size: 13px;">Cancel</a>

        </form>
      </div>
    </div>
  </main>
@endsection