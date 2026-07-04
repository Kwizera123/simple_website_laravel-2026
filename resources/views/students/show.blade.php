@extends('layouts.app')
@section('content')
  <h1>Student Details</h1>
  <p><strong>Name:</strong> {{ $student->name }}</p>
  <p><strong>Email:</strong> {{ $student->email }}</p>
  <p><strong>Age:</strong> {{ $student->age }}</p>
  <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
@endsection