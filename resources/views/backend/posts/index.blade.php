@extends('layouts.master')


<body>
  @section('content')


    <main class="main-content">


      <div class="welcome-post">
        <h1>All Posts</h1>
        <a class="btn" href="{{ route('posts.create') }}">
          Create New Post
        </a>
      </div>
      @if (session('success'))
        <p class="notification">{{ session('success') }}</p>
      @endif

      <div class="content-grid">

        @forelse($posts as $post)
          <div class="card">
            <span class="card-tag">{{ $post->tag }}</span>
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->content }}</p>
            <div class="arrange">
              <a href="{{ route('posts.edit', $post->id) }}" class="btn-post"
                style="padding: 6px 12px; font-size: 13px;">Edit
                Post</a>

              <form action="{{ route('posts.destroy', $post->id) }}" method="POST">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn-post danger" style="padding: 6px 12px; font-size: 13px;"
                  onclick="logInteraction('Card 1 Action')">
                  Delete Post
                </button>

              </form>


              <a href="{{ route('posts.show', $post->id) }}" class="btn success"
                style="padding: 6px 12px; font-size: 13px;">View
                Post</a>
            </div>

          </div>

        @empty <p>No posts found.</p>

        @endforelse


      </div>
      <br>
      <p style="text-align: center; color: green;"> {{ $posts->firstItem() }} - {{ $posts->lastItem() }} of
        {{ $posts->total() }}
      </p>
      {{-- {{
      $posts->links() }}
      --}}
    </main>
  @endsection


</body>