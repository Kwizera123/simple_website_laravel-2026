@extends('layouts.master')

<body>
  @section('content')
    <h1>Welcome to the Student Page, {{ $title }} <b>{{ $name }}</b></h1>
    <h2>Student Name: <b>{{ $name }}</b></h2>
    <h2>Student Email: <b>{{ $email }}</b></h2>
    <h2>Student Calculation: <b>{{ 8 + 5 }}</b></h2>
    @if ($isLoggedIn)
      <h2>Student Status: <b>Welcome Back!</b></h2>
    @else
      <h2>Student Status: <b>Please Log In</b></h2>
    @endif

    <h2>Student List:</h2>
    <ul>
      @foreach ($student as $studen)
        <li>{{ $studen }}</li>
      @endforeach

      @if($isAdmin)
        <h2 style="color:green;">Go to Admin Panel </h2>
      @else
        <h2 style="color:red;">Please Sign in as an Admin</h2>
      @endif

  @endsection
</body>

</html>