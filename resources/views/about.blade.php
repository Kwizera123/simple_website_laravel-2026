@extends('layouts.index')


<body>
  @section('content')
    <main class="main-content">
      @forelse ($abouts as $about)
        <div class="hero-showcase">
          <h1 id="mainDisplayHeader">{{ $about->title }} </h1>
          <p>{{ $about->content }}</p>


        </div>
      @empty
        <p>No heroes available</p>
      @endforelse
    </main>
  @endsection
</body>

</html>