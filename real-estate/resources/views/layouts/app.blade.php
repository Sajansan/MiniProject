<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · EstateHub</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/estatehub.css') }}">
</head>
<body>
<a class="visually-hidden-focusable skip-link" href="#main">Skip to content</a>
<nav class="navbar navbar-expand-md" aria-label="Main navigation">
    <div class="container">
        <a class="navbar-brand" href="{{ route('properties.index') }}"><span class="brand-mark" aria-hidden="true">E</span> EstateHub</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#site-nav" aria-controls="site-nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="site-nav">
            <ul class="navbar-nav align-items-md-center ms-auto gap-md-3 py-2 py-md-0">
                @auth
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('properties.index')]) href="{{ route('properties.index') }}">All properties</a></li>
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('properties.mine')]) href="{{ route('properties.mine') }}">My listings</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-primary my-2 my-md-0" href="{{ route('properties.create') }}">+ New listing</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-secondary" type="submit">Sign out</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Sign in</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-primary" href="{{ route('register') }}">Create account</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
<main id="main" class="container page-content">
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous" defer></script>
<script src="{{ asset('js/estatehub.js') }}" defer></script>
</body>
</html>
