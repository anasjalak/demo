<h2>Add New User</h2>
<form action="{{ route('users.store') }}" method="POST">
    @csrf
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Save</button>
</form>
