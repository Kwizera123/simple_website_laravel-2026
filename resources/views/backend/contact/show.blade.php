@extends('layouts.master')
@section('content')
  <main class="main-content">
    <div class="welcome-hero">
      <br>
      <h1 style="color:#111844;"> Read Message</h1>
      <label for="message" class="form-label">Subject:</label><br>
      <span class=" card-tag" style="padding: 6px 12px; font-size: 20px;">{{ $contact->subject }}</span>
      <br> <label for="name" class="form-label">Name:</label>
      <h2> {{ $contact->name }}</h2><br>
      <label for="email" class="form-label">Email:</label>
      <h3> {{ $contact->email }}</h3><br>
      <label for="message" class="form-label">Message:</label>
      <p>{{ $contact->message }}</p>
      <h6>
        <span class="created-at">Sent At: </span>{{ $contact->created_at }}
      </h6>
    </div>
    <a href="{{ route('contacts.delete', $contact->id) }}" class="btn danger"
      style="padding: 6px 12px; font-size: 13px;">Delete
      Message</a>
    <a href="{{ route('contacts.index') }}" class="btn " style="padding: 6px 12px; font-size: 13px;">Cancel</a>
  </main>
@endsection