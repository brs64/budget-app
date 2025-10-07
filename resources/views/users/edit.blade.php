<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit user</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
    <h1>Edit user</h1>

    @if ($errors->any())
        <div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        @include('users._form', ['user' => $user])
        <button class="btn btn-primary">Update</button>
        <a href="{{ url('/') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>