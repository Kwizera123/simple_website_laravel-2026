@extends('layouts.master')


<body>
  @section('content')


    <main class="main-content">

      <div class="welcome-post">
        <h1>All Contact Message</h1>

      </div>
      @if (session('success'))
        <p class="notification">{{ session('success') }}</p>
      @endif
      <form method="GET">
        <input type="text" class="search-bar" name="search" placeholder="Search contacts..."
          value="{{ request('search') }}">
        <button type="submit" class="btn view">Search</button>
      </form>
      <div class="content-grid">

        <div class="table-container">
          <h2>Contact Submissions</h2>
          <table id="dataTable">
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="tableBody">
              <!-- Dynamic rows will be inserted here by JavaScript -->
              @forelse($contacts as $contact)


                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $contact->name }}</td>
                  <td>{{ $contact->email }}</td>
                  <td>{{ $contact->subject }}</td>
                  <td class="truncate">{{ $contact->message }}</td>
                  <td style="width: 100px">
                    <a href=" {{ route('contacts.show', $contact->id) }}" class="btn btn-view">View</a>

                    {{-- <button class="" onclick="deleteMessage(1)">Delete</button> --}}

                    <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST">

                      @csrf
                      @method('DELETE')

                      <button type="submit" class="btn btn-delete">Delete
                      </button>

                    </form>
                  </td>
                </tr>
              @empty <p>No contacts found.</p>

              @endforelse
            </tbody>
          </table>
        </div>

        <!-- View Message Modal -->





      </div>

      {{-- {{ $posts->links() }} --}}
    </main>
  @endsection

  <script src=" script.js"></script>
</body>