<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Create user</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    @include('partials.navbar')

<div class="container">
    <h1>Create user</h1>
    @if ($errors->any())
        <div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        @include('users._form', ['user' => null])
        <button class="btn btn-primary">Save</button>
        <a href="{{ url('/') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

    @include('partials.footer')
</body>
</html>