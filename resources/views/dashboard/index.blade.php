@extends('layouts.master')


<body>
  @section('content')


    <main class="main-content">


      <div class="welcome-hero">
        <div class="content-grid">

          <div class="card">
            <span class="card-tag">Posts</span>
            <h2 class="posts">Total Posts</h2>
            <h1>{{ $totalPosts }}</h1>
            <div class=" arrange">
              <a href="{{ route('posts.index') }}" class="btn success" style="padding: 6px 12px; font-size: 13px;">View
                Post</a>
            </div>

          </div>

          <div class="card">
            <span class="card-tag">Student</span>
            <h2 class="students">Total Students</h2>
            <h1>{{ $totalStudent }}</h1>
            <div class="arrange">


              <a href="{{ route('students.index') }}" class="btn success" style="padding: 6px 12px; font-size: 13px;">View
                Students</a>
            </div>

          </div>

          <div class="card">
            <span class="card-tag">Home Page Hero</span>
            <h2 class="hero">Home Hero</h2>
            <h1>{{ $totalHero }}</h1>
            <div class="arrange">
              <a href="{{ route('heroes.index') }}" class="btn success" style="padding: 6px 12px; font-size: 13px;">View
                Hero</a>
            </div>

          </div>

          <div class="card">
            <span class="card-tag">About Page</span>
            <h2 class="about">About Page</h2>
            <h1>{{ $totalAbout }}</h1>
            <div class="arrange">
              <a href="{{ route('abouts.index') }}" class="btn success" style="padding: 6px 12px; font-size: 13px;">View
                About</a>
            </div>
          </div>

          <div class="card">
            <span class="card-tag">Contact Page</span>
            <h2 class="contact">Contact Page</h2>
            <h1>{{ $totalContact }}</h1>
            <div class="arrange">
              <a href="{{ route('contacts.index') }}" class="btn success" style="padding: 6px 12px; font-size: 13px;">View
                Contact</a>
            </div>
          </div>

        </div>
      </div>

      {{-- {{ $posts->links() }} --}}

    </main>
  @endsection



</body>