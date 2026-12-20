<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

  <div class="container">

    <h2>Student Registration Form</h2>

    @if(session('success'))
      <div class="success">
        {{ session('success') }}
      </div>
    @endif

    @if($errors->any())
      <ul class="errors">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    @endif

    <form action="{{ url('/students/store') }}" method="POST">
      @csrf

      <label for="student_name">Student Name</label>
      <input type="text" id="student_name" name="student_name" placeholder="Enter student name"
        value="{{ old('student_name') }}" maxlength="100" required>

      <label for="registration_number">Registration Number</label>
      <input type="text" id="registration_number" name="registration_number" placeholder="Enter registration number"
        value="{{ old('registration_number') }}" maxlength="50" required>

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" placeholder="Enter email address" value="{{ old('email') }}"
        maxlength="100" required>

      <label for="gender">Gender</label>
      <select id="gender" name="gender" required>
        <option value="">Select Gender</option>
        <option value="Male" @selected(old('gender') === 'Male')>
          Male
        </option>
        <option value="Female" @selected(old('gender') === 'Female')>
          Female
        </option>
      </select>

      <button type="submit">Register Student</button>
    </form>

    <a href="{{ url('/students') }}" class="view-btn">
      View Registered Students
    </a>

  </div>

</body>

</html>