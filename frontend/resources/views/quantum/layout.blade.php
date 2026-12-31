<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quantum Atlas')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --ink:#172234; --muted:#667085; --line:#dfe5ec; --paper:#f7f8fa; --navy:#15345a; --cyan:#3bb8b2; --amber:#e1a73a; }
        body { margin:0; background:var(--paper); color:var(--ink); font-family:"DM Sans",sans-serif; }
        h1,h2,h3,h4,.brand { font-family:"Manrope",sans-serif; }
        .topbar { height:72px; background:#fff; border-bottom:1px solid var(--line); }
        .brand-mark { width:38px;height:38px;border-radius:11px;background:var(--navy);display:grid;place-items:center;color:#fff;box-shadow:0 8px 20px rgba(21,52,90,.16); }
        .brand-name { letter-spacing:-.02em;font-weight:800;font-size:1.05rem; }
        .nav-link-custom { color:#667085;text-decoration:none;font-weight:600;font-size:.9rem;padding:.55rem .8rem;border-radius:8px; }
        .nav-link-custom.active,.nav-link-custom:hover { background:#edf3f7;color:var(--navy); }
        .main-shell { min-height:calc(100vh - 72px); }
        .btn-primary-custom { background:var(--navy);border:1px solid var(--navy);color:#fff;border-radius:9px;font-weight:700;padding:.72rem 1rem; }
        .btn-primary-custom:hover { background:#0d294a;border-color:#0d294a;color:#fff; }
        .btn-ghost { border:1px solid var(--line);background:#fff;border-radius:9px;color:var(--ink);font-weight:700;padding:.72rem 1rem; }
        .btn-ghost:hover { border-color:#b7c2cf;background:#f9fafb;color:var(--ink); }
        .card-clean { background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 12px 34px rgba(31,42,55,.045); }
        .form-control,.form-select { border-color:var(--line);border-radius:9px;padding:.72rem .85rem; }
        .form-control:focus,.form-select:focus { border-color:#91aaa9;box-shadow:0 0 0 .22rem rgba(59,184,178,.12); }
        .badge-level { border-radius:999px;font-size:.72rem;font-weight:800;padding:.38rem .58rem; }
        .level-dasar { background:#eaf7f5;color:#257d78; }
        .level-menengah { background:#edf3fa;color:#315d8b; }
        .level-lanjutan { background:#fff3df;color:#986917; }
        .level-ahli { background:#f7eaf0;color:#91485e; }
        .equation { background:#14243a;color:#eaf2f7;border-radius:12px;padding:1.25rem;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;overflow-x:auto; }
        .code-block { background:#111a27;color:#dce7f2;border-radius:12px;padding:1rem;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:.82rem;overflow-x:auto; }
        @media (max-width:767.98px) { .topbar{height:auto;padding:.75rem 0}.main-shell{min-height:calc(100vh - 64px)} }
    </style>
</head>
<body>
    <header class="topbar d-flex align-items-center">
        <div class="container d-flex align-items-center justify-content-between">
            <a class="d-flex align-items-center gap-2 text-decoration-none text-dark" href="{{ route('quantum-topics.index') }}">
                <span class="brand-mark"><i class="bi bi-atom"></i></span>
                <span class="brand-name">Quantum Atlas</span>
            </a>
            <nav class="d-flex align-items-center gap-1">
                <a class="nav-link-custom {{ request()->routeIs('quantum-topics.index', 'quantum-topics.show', 'quantum-topics.edit') ? 'active' : '' }}" href="{{ route('quantum-topics.index') }}">Materi</a>
                <a class="nav-link-custom {{ request()->routeIs('learning-paths.*') ? 'active' : '' }}" href="{{ route('learning-paths.index') }}">Jalur Belajar</a>
                <a class="nav-link-custom {{ request()->routeIs('quantum-topics.create') ? 'active' : '' }} d-none d-md-inline" href="{{ route('quantum-topics.create') }}">Tambah</a>
            </nav>
        </div>
    </header>
    <main class="main-shell">@yield('content')</main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
