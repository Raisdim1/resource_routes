<h1>Employees</h1>
<a href="{{ route('employees.create') }}">New Employee</a>

<ul>
@foreach($employees as $employee)
    <li>
        {{ $employee->firstname }} {{ $employee->lastname }}
        <a href="{{ route('employees.show', $employee) }}">View</a>
        <a href="{{ route('employees.edit', $employee) }}">Edit</a>
        <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </li>
@endforeach
</ul>
