<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Laravel Learning</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>
  <header>
    <nav class="active">
      <a href="{{ '/' }}">Home</a>
      <a href="{{ ('../about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
      <a href="{{ ('../contact') }}">Contact</a>
    </nav>
    <h2>My Website</h2>
    <hr>
  </header>

  @yield('content')
  <hr>

  <footer>
    <p>&copy; 2024 My Website. All rights reserved.</p>
  </footer>
</body>

</html>