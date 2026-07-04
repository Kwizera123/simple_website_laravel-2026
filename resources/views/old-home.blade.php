@extends('layouts.index')

<body>
  @section('content')



    <h1>Welcome <i>Mr.</i> <b>{{ $name }}</b></h1>
    <h2>Your email is: <b>{{ $email }}</b></h2>
    <h3>Your age is: <b>{{ $age }}</b></h3>

    <h2 style="color: cornflowerblue">Students List</h2>
    <ul>

      <table>
        <th style="border: 1px solid">Name</th>
        <th style="border: 1px solid">Email</th>
        <th style="border: 1px solid">Age</th>
        @foreach($students as $student)
          <tr>
            <td style="border: 1px solid">{{ $student->name }}</td>
            <td style="border: 1px solid">{{ $student->email }}</td>
            <td style="border: 1px solid">{{ $student->age }}</td>
          </tr>
        @endforeach
      </table>

    </ul>

  @endsection


</body>


</html>