<!DOCTYPE html>
<html>
<head>
    <title>Employee Details</title>
</head>
<body>
    <h1>Employee Details</h1>

    <p><strong>First Name:</strong> {{ $employee->firstname }}</p>
    <p><strong>Last Name:</strong> {{ $employee->lastname }}</p>

    <a href="{{ route('employees.edit', $employee) }}">Edit</a> |
    <a href="{{ route('employees.index') }}">Back to list</a>
</body>
</html>
