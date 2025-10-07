<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.navbar')

    <main class="container py-5">
        {{-- Welcome Page with user's name if logged in --}}
        @auth
            <h1 class="mb-3">Welcome, {{ auth()->user()->name }}!</h1>
            <p class="lead">Welcome to your budget app.</p>
        @else
            <h1 class="mb-3">Welcome to BudgetApp!</h1>
            <p class="lead">Please log in or register to manage your budget.</p>
        @endauth
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>