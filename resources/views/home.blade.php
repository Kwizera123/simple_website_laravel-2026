@extends('layouts.index')

<body>
  @section('content')
    <main class="main-content">
      @forelse ($heroes as $hero)
        <div class="hero-showcase">
          <h1 id="mainDisplayHeader">{{ $hero->title }}</h1>
          <p>{{ $hero->content }}</p>
          <a href="{{ $hero->link }}" class="btn">Get Started</a>
        </div>
      @empty
        <p>No heroes available</p>
      @endforelse

      <div class="content-grid">
        @forelse ($posts as $post)
          <div class="card data-card">
            <span class="card-tag">{{ $post->tag }}</span>
            <h2>{{ $post->title }}</h2>
            <p> {{ Str::limit($post->content, 150) }}</p>
            <a href="{{ route('readall.show', $post) }}" class="btn btn-outline"
              style="padding: 6px 12px; font-size: 13px;">Read
              More</a>
          </div>
        @empty
          <p>No Posts available</p>

        @endforelse
      </div>

      {{-- <div class="card data-card">
        <h2>Student Metrics</h2>
        <p>Audit lesson tracking indexes, progress loops, validation certificates, and total active session lengths.
        </p>
        <button class="btn btn-outline" style="padding: 6px 12px; font-size: 13px;"
          onclick="logTelemetry('Card Two')">Review Records</button>
      </div> --}}

      {{-- <div class="card data-card">
        <h2>Server Hub</h2>
        <p>Monitor transaction delivery limits, database storage configurations, and caching instances smoothly.</p>
        <button class="btn btn-outline" style="padding: 6px 12px; font-size: 13px;"
          onclick="logTelemetry('Card Three')">Server Diagnostics</button>
      </div> --}}

    </main>

  @endsection


</body>


</html>