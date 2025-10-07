<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ url('/') }}">BudgetApp</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <!-- add nav links here -->
      </ul>

      <div class="d-flex">
        {{-- show account/logout when authenticated, otherwise show login --}}
        @auth
            <a href="{{ route('users.show', ['user' => auth()->id()]) }}" class="btn btn-outline-light me-2">Account</a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
        @endauth
      </div>
    </div>
  </div>
</nav>