<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library') | RUPP Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --library-green: #138653; --library-green-dark: #0e7044; }
        body { background: #f6f7f8; color: #20252a; font-size: .94rem; }
        .navbar-library { background: var(--library-green); }
        .navbar-library .navbar-brand { font-weight: 700; }
        .page-shell { max-width: 1120px; }
        .content-card { border: 0; box-shadow: 0 1px 4px #18232b12; }
        .btn-library { --bs-btn-bg: var(--library-green); --bs-btn-border-color: var(--library-green); --bs-btn-color: white; --bs-btn-hover-bg: var(--library-green-dark); --bs-btn-hover-border-color: var(--library-green-dark); --bs-btn-hover-color: white; }
        .table thead th { background: #f8f9fa; white-space: nowrap; font-size: .82rem; }
        .table td { vertical-align: middle; }
        .book-title { font-weight: 650; }
        .book-author { color: #68717a; font-size: .84rem; }
        .action-group { display: flex; justify-content: flex-end; gap: .3rem; }
        .action-button { width: 34px; height: 32px; display: inline-grid; place-items: center; padding: 0; }
        .action-button svg { width: 15px; height: 15px; }
        .pagination { margin-bottom: 0; }
        .page-link { color: var(--library-green); }
        .page-item.active .page-link { background: var(--library-green); border-color: var(--library-green); }
        .form-card { max-width: 720px; margin-inline: auto; }
        footer { color: #707981; font-size: .82rem; }
        @media (max-width: 767.98px) { .table-responsive { border-radius: .375rem; } .filter-actions { width: 100%; } .filter-actions .btn { flex: 1; } }
    </style>
    @stack('styles')
</head>
<body class="min-vh-100 d-flex flex-column">
<nav class="navbar navbar-expand-lg navbar-dark navbar-library">
    <div class="container page-shell">
        <a class="navbar-brand" href="{{ route('books.index') }}"><span class="me-2" aria-hidden="true">▣</span>RUPP Library</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#libraryNav" aria-controls="libraryNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="libraryNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">Books</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}" href="{{ route('members.index') }}">Members</a></li>
            </ul>
            <a class="btn btn-sm btn-light" href="{{ request()->routeIs('members.*') ? route('members.create') : route('books.create') }}">＋ New {{ request()->routeIs('members.*') ? 'member' : 'book' }}</a>
        </div>
    </div>
</nav>
<main class="container page-shell py-4 flex-grow-1">
    @if (session('success')) <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div> @endif
    @if (session('error')) <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div> @endif
    @yield('content')
</main>
<footer class="container page-shell text-center py-3">Web &amp; Cloud Technology | Faculty of Engineering, RUPP</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
