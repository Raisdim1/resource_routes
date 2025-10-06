<!DOCTYPE html>
<html>
<head>
    <title>Create Employee</title>
</head>
<body>
    <h1>Add New Employee</h1>

    <form action="{{ route('employees.store') }}" method="POST">
        @csrf
        <label>First Name:</label>
        <input type="text" name="firstname" required><br><br>

        <label>Last Name:</label>
        <input type="text" name="lastname" required><br><br>

        <button type="submit">Save</button>
    </form>

    <a href="{{ route('employees.index') }}">Back</a>
</body>
</html>
