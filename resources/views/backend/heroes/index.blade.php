@extends('layouts.master')


<body>
  @section('content')


    <main class="main-content">

      @foreach ($heroes as $hero)


        <div class="welcome-hero">
          <h1 id="dynamicHeader">{{ $hero->title }}</h1>
          <p>{{ $hero->content }}</p>
          <a href="{{ $hero->link }}" class="btn">Get
            Started</a>
        </div>
      @endforeach

      <div class="welcome-post">
        <h1>Hero Section Content</h1>
        <a class="btn" href="{{ route('heroes.create') }}">
          Create New Hero
        </a>
      </div>
      @if (session('success'))
        <p class="notification">{{ session('success') }}</p>
      @endif

      <div class="content-grid">

        @forelse($heroes as $hero)
          <div class="card">
            <span class="card-tag">{{ $hero->link }}</span>
            <h2>{{ $hero->title }}</h2>
            <p>{{ $hero->content }}</p>
            <div class="arrange">
              <a href="{{ route('heroes.edit', $hero->id) }}" class="btn-post"
                style="padding: 6px 12px; font-size: 13px;">Edit
                Hero</a>

              <form action="{{ route('heroes.destroy', $hero->id) }}" method="POST">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn-post danger" style="padding: 6px 12px; font-size: 13px;">
                  Delete Hero
                </button>

              </form>


              <a href="{{ route('heroes.show', $hero->id) }}" class="btn success"
                style="padding: 6px 12px; font-size: 13px;">View
                Hero</a>
            </div>

          </div>

        @empty <p>No Hero found.</p>

        @endforelse


      </div>

      {{-- {{ $posts->links() }} --}}
    </main>
  @endsection

</body>