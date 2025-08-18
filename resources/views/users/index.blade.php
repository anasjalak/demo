<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
</head>
<body>
<h2>Users List</h2>
<a href="{{ route('users.create') }}">Add New User</a>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Actions</th>
    </tr>
    @foreach($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>
            <a href="{{ route('users.edit', $user) }}">Edit</a>
                   <a href="{{ route('users.show', $user) }}">View</a>
            <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
</body>
@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif
</html>
