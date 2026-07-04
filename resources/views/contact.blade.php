@extends('layouts.index')

<body>
  @section('content')

    <main class="main-content">

      <div class="hero-showcase">

        <form class="contact-form" action="{{ route('contact.store') }}" method="POST">

          @csrf

          <h1>Contact Us</h1>
          <p>This is the Laravel contact page content.</p>
          <input type="text" name="name" class="search-bar" value="{{ old('name') }}" placeholder="Your Name"><br><br>
          <input type="text" name="email" class="search-bar" value="{{ old('email') }}" placeholder="Your Email"><br><br>
          <input type="text" name="subject" class="search-bar" value="{{ old('subject') }}" placeholder="Subject"><br><br>
          <textarea name="message" class="description"
            placeholder="Type your message here...">{{ old('message') }}</textarea>

          <br><br>
          <button class="btn success">Contact Us</button>
      </div>
      </form>
    </main>

  @endsection
</body>