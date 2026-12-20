<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management System | RP Tumba College</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="home-page">

    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="logo">
            RP TUMBA COLLEGE
        </div>

        <div class="nav-links">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/students/create') }}">Register Student</a>
            <a href="{{ url('/students') }}">View Students</a>
        </div>
    </nav>

    <!-- Welcome Section -->
    <section class="hero">

        <h1>Welcome to the Student Management System</h1>

        <p>
            A simple and efficient system for managing student
            information at RP Tumba College.
        </p>

        <p>
            Register new students, view student records,
            update information, and manage student data
            in one convenient place.
        </p>

        <div class="hero-buttons">

            <a href="{{ url('/students/create') }}" class="primary-btn">
                Register New Student
            </a>

            <a href="{{ url('/students') }}" class="secondary-btn">
                View Registered Students
            </a>

        </div>

    </section>

    <!-- Dashboard Section -->
    <section class="dashboard">

        <h2>Student Management Dashboard</h2>

        <div class="dashboard-cards">

            <!-- Total Students -->
            <div class="dashboard-card">

                <h3>Total Students</h3>

                <h1>{{ $totalStudents }}</h1>

                <p>
                    Students currently registered
                    in the system.
                </p>

            </div>

            <!-- Register Student -->
            <div class="dashboard-card">

                <h3>Student Registration</h3>

                <p>
                    Register new students by entering their
                    names, registration numbers, email
                    addresses, and gender.
                </p>

                <a href="{{ url('/students/create') }}">
                    Register Student
                </a>

            </div>

            <!-- Student Records -->
            <div class="dashboard-card">

                <h3>Student Records</h3>

                <p>
                    Access registered student information,
                    update existing records, and remove
                    records when necessary.
                </p>

                <a href="{{ url('/students') }}">
                    Manage Students
                </a>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer class="home-footer">
        <p>
            &copy; {{ date('Y') }} RP Tumba College |
            Student Management System
        </p>
    </footer>

</body>

</html>