<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Student</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

  <div class="container">

    <h2>Edit Student</h2>

    @if($errors->any())
      <ul class="errors">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    @endif

    <form action="{{ url('/students/' . $student->id) }}" method="POST">
      @csrf
      @method('PUT')

      <label for="student_name">Student Name</label>
      <input type="text" id="student_name" name="student_name" value="{{ old('student_name', $student->student_name) }}"
        maxlength="100" required>

      <label for="registration_number">Registration Number</label>
      <input type="text" id="registration_number" name="registration_number"
        value="{{ old('registration_number', $student->registration_number) }}" maxlength="50" required>

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}" maxlength="100" required>

      <label for="gender">Gender</label>
      <select id="gender" name="gender" required>
        <option value="Male" @selected(old('gender', $student->gender) == 'Male')>
          Male
        </option>

        <option value="Female" @selected(old('gender', $student->gender) == 'Female')>
          Female
        </option>
      </select>

      <button type="submit">Update Student</button>
    </form>

    <a href="{{ url('/students') }}" class="view-btn">
      Back to Students
    </a>

  </div>

</body>

</html>