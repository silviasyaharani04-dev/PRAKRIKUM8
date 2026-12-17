<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SiPustaka - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">SiPustaka</a>
        @auth
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="{{ route('buku.index') }}">Buku</a>
            <a class="nav-link" href="{{ route('peminjaman.index') }}">Peminjaman</a>
            @if(auth()->user()->role === 'admin')
                <a class="nav-link" href="{{ route('users.index') }}">Pengguna</a>
            @endif
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-light btn-sm">Logout ({{ auth()->user()->name }})</button>
        </form>
        @endauth
    </div>
</nav>
<main class="container py-4">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @yield('content')
</main>
</body>
</html>
