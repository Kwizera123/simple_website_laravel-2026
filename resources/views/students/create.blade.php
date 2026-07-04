@extends('layouts.app')

@section('content')
  <div>
    <div class="modal-box">
      <h3>Add Student</h3>
      <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <div class="form-group">
          <label for="userName">Name:</label>
          <input type="text" name="name" id="userName" placeholder="e.g. Kwizera Sinapy" required>
        </div>

        <div class="form-group">
          <label for="userEmail">Email:</label>
          <input type="email" name="email" id="userEmail" placeholder="e.g. kwizera@example.com" required>
        </div>
        <div class="form-group">
          <label for="userAge">Age:</label>
          <input type="number" name="age" id="userAge" placeholder="e.g. 20" required>
        </div>

        <div class="modal-actions">
          <button class="btn btn-add" type="submit">Add Student</button>
        </div>
      </form>
    </div>
  </div>

@endsection