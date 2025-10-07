<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Users</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
    <h1>Users</h1>

    @if(!auth()->user()->isAdmin)
        <div class="alert alert-warning">You do not have permission to view this page.</div>
        <script>window.location.href = "{{ url('/') }}";</script>
    @endif
    <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Create user</a>

    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th></th></tr></thead>
        <tbody>
        @foreach($users as $u)
            <tr>
                <td>{{ $u->id }}</td>
                <td><a href="{{ route('users.show', $u) }}">{{ $u->name }}</a></td>
                <td>{{ $u->email }}</td>
                <td>
                    <a class="btn btn-sm btn-secondary" href="{{ route('users.edit', $u) }}">Edit</a>
                    <form action="{{ route('users.destroy', $u) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete user?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $users->links() }}
</div>
</body>
</html>