@extends('layouts.app')

@section('content')

  <div class="container">
    <div class="table-header">
      <h1>Students</h1>
      <a href="{{ route('students.create') }}" class="btn btn-add" onclick="toggleModal()">+ Add Student</a>
    </div>

    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Email</th>
            <th>
              <span class="status-badge status-active">Action</span>
          </tr>
        </thead>
        @foreach ($students as $student)
          <tbody>
            <tr>

              <td>{{ $student->id }}</td>
              <strong>
                <td>{{ $student->name }}</td>
              </strong>
              <td>{{ $student->email }}</td>
              <td class="action">
                <a href="{{ route('students.show', $student->id) }}" class="btn btn-view">View Details</a>
                <a href=" {{ route('students.edit', $student->id) }}" class="btn btn-edit">Edit</a>

                <form action="{{ route('students.destroy', $student) }}" method="POST">

                  @csrf
                  @method('DELETE')

                  <button type="submit" class="btn btn-delete">
                    Delete
                  </button>
                </form>
              </td>

            </tr>
          </tbody>
        @endforeach
      </table>
    </div>

  </div>

@endsection