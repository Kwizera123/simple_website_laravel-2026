@extends('layouts.app')
@section('content')
  <h1>Edit Student</h1>
  <form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group">
      <label for="name">Name:</label>
      <input type="text" class="form-control" id="name" name="name" value="{{ $student->name }}" required>
    </div>
    <div class="form-group">
      <label for="email">Email:</label>
      <input type="email" class="form-control" id="email" name="email" value="{{ $student->email }}" required>
    </div>
    <div class="form-group">
      <label for="age">Age:</label>
      <input type="number" class="form-control" id="age" name="age" value="{{ $student->age }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update Student</button>
  </form>
@endsection