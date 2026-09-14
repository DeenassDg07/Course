<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Курсы онлайн')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --brand: #667eea; --brand-dark: #5a67d8; --surface: #f5f5f5; }
        body { font-family: Arial, sans-serif; background: var(--surface); color: #333; min-height: 100vh; }
        .navbar { background: var(--brand); }
        .navbar-brand, .navbar .nav-link { color: #fff; }
        .navbar .nav-link:hover, .navbar .nav-link:focus, .navbar .nav-link.active { color: #fff; text-decoration: underline; text-underline-offset: .3rem; }
        .btn-primary { --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand); --bs-btn-hover-bg: var(--brand-dark); --bs-btn-hover-border-color: var(--brand-dark); }
        .btn-outline-primary { --bs-btn-color: var(--brand); --bs-btn-border-color: var(--brand); --bs-btn-hover-bg: var(--brand); --bs-btn-hover-border-color: var(--brand); }
        .page-wrap { padding-top: 2rem; padding-bottom: 3rem; }
        .panel, .course-card { background: #fff; border: 0; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        .course-card { height: 100%; overflow: hidden; transition: transform .2s, box-shadow .2s; }
        .course-card:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(0,0,0,.12); }
        .course-cover { width: 100%; height: 190px; object-fit: cover; background: linear-gradient(135deg, #667eea, #764ba2); }
        .course-cover-placeholder { display: grid; place-items: center; color: #fff; font-size: 3rem; font-weight: 700; }
        .progress { height: .7rem; }
        .stat-value { color: var(--brand); font-size: 2rem; font-weight: 700; }
        .table > :not(caption) > * > * { vertical-align: middle; }
        .lesson-content { line-height: 1.75; white-space: pre-line; }
        .video-frame { aspect-ratio: 16 / 9; width: 100%; border: 0; border-radius: 8px; }
        .required::after { content: ' *'; color: #dc3545; }
        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 .25rem rgba(102,126,234,.2); }
        @media (max-width: 767.98px) { .page-wrap { padding-top: 1rem; } .course-cover { height: 170px; } }
    </style>
    @stack('styles')
</head>
<body>
    @include('blocks.navbar')
    <main class="container page-wrap">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger"><strong>Проверьте данные:</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
