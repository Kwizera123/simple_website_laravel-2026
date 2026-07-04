@extends('layouts.master')


<body>
  @section('content')


    <main class="main-content">

      <div class="welcome-post">
        <h1>About Section Content</h1>
        <a class="btn" href="{{ route('abouts.create') }}">
          Create New About
        </a>
      </div>
      @if (session('success'))
        <p class="notification">{{ session('success') }}</p>
      @endif

      <div class="content-grid">

        @forelse($abouts as $about)
          <div class="card">
            <span class="card-tag">{{ $about->image }}</span>
            <h2>{{ $about->title }}</h2>
            <p>{{ $about->content }}</p>
            <div class="arrange">
              <a href="{{ route('abouts.edit', $about->id) }}" class="btn-post"
                style="padding: 6px 12px; font-size: 13px;">Edit
                About</a>

              <form action="{{ route('abouts.destroy', $about->id) }}" method="POST">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn-post danger" style="padding: 6px 12px; font-size: 13px;">
                  Delete About
                </button>

              </form>


              <a href="{{ route('abouts.show', $about->id) }}" class="btn success"
                style="padding: 6px 12px; font-size: 13px;">View
                About</a>
            </div>

          </div>

        @empty <p>No About found.</p>

        @endforelse


      </div>

      {{-- {{ $posts->links() }} --}}
    </main>
  @endsection

</body>