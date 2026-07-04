@extends('layouts.app')


<body>
  @section('content')
    <h1>All Titles</h1>

    <a href="{{ route('titles.create') }}">
      Create New Title
    </a>

    <hr>

    @forelse($titles as $title)

      <h3>{{ $title->title }}</h3>


      <a href="{{ route('titles.edit', $title->id) }}">
        Edit
      </a>

      <form action="{{ route('titles.destroy', $title->id) }}" method="POST">

        @csrf
        @method('DELETE')

        <button type="submit">
          Delete
        </button>

      </form>

      <hr>

    @empty

      <p>No titles found.</p>

    @endforelse


  @endsection
</body>

</html>