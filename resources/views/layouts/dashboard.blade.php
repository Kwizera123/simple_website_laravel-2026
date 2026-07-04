<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title></title>
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
  <script src="{{ asset('js/dashboard.js') }}" defer></script>
</head>

<body>

  <aside>
    <div class="sidebar-brand">Admin Panel</div>
    <ul class="sidebar-menu">
      <li class="nav-item active" data-target="home-view"><a>Home</a></li>
      <li class="nav-item" data-target="students-view"><a>Students CRUD</a></li>
      <li class="nav-item" data-target="courses-view"><a>Courses Catalog</a></li>
      <li class="nav-item" data-target="services-view"><a>Our Services</a></li>
      <li class="nav-item" data-target="about-view"><a>About Us</a></li>
      <li class="nav-item" data-target="contact-view"><a>Contact Page</a></li>
      <li class="nav-item" data-target="titles-view"><a href="{{ route('titles.index') }}">Edit
          Title</a></li>
    </ul>
  </aside>

  <div class=" app-container">
    <main>

      @yield('content')





    </main>

    <footer>
      <p>&copy; 2026 Student Administrative Control Systems. All Rights Reserved. Engineered for performance
        optimization.</p>
    </footer>
  </div>
</body>

</html>