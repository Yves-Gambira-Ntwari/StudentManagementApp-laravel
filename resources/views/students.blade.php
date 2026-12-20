<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Registered Students</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

  <div class="students-container">

    <div class="students-header">
      <h2>Registered Students</h2>

      <a href="{{ url('/students/create') }}" class="add-btn">
        + Register New Student
      </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
      <div class="success">
        {{ session('success') }}
      </div>
    @endif

    <!-- Students Table -->
    <div class="table-responsive">

      <table class="students-table">

        <thead>
          <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Registration Number</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>

          @forelse($students as $student)

            <tr>
              <td>{{ $student->id }}</td>

              <td>{{ $student->student_name }}</td>

              <td>{{ $student->registration_number }}</td>

              <td>{{ $student->email }}</td>

              <td>{{ $student->gender }}</td>

              <td>
                <div class="action-buttons">

                  <!-- Edit Student -->
                  <a href="{{ url('/students/' . $student->id . '/edit') }}" class="edit-btn">
                    Edit
                  </a>

                  <!-- Delete Student -->
                  <form action="{{ url('/students/' . $student->id) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this student?');">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="delete-btn">
                      Delete
                    </button>
                  </form>

                </div>
              </td>
            </tr>

          @empty

            <tr>
              <td colspan="6" class="empty-message">
                No students registered yet.
              </td>
            </tr>

          @endforelse

        </tbody>

      </table>

    </div>

  </div>

</body>

</html>