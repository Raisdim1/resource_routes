<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
</head>
<body>
    <h1>Edit Employee</h1>

    <form action="{{ route('employees.update', $employee) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label>First Name:</label>
        <input type="text" name="firstname" value="{{ $employee->firstname }}" required><br><br>

        <label>Last Name:</label>
        <input type="text" name="lastname" value="{{ $employee->lastname }}" required><br><br>

        <button type="submit">Update</button>
    </form>

    <a href="{{ route('employees.index') }}">Back</a>
</body>
</html>
