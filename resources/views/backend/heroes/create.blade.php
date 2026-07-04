@extends('layouts.master')

@section('content')
  <main class="main-content">
    <h1>Create Hero</h1>

    <div class="hero-showcase">
      <form action="{{ route('heroes.store') }}" method="POST">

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
        <input type="text" name="link" class="search-bar" value="{{ old('link') }}" placeholder="Link">
        <br><br>

        <textarea name="content" class="description" placeholder="Type Description...">{{ old('content') }}</textarea>

        <br><br>

        <button type="submit" class="btn">
          Save
        </button>
        <a href="{{ route('heroes.index') }}" class="btn danger" style="padding: 6px 12px; font-size: 13px;">Cancel</a>

      </form>
    </div>
  </main>
@endsection