<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Perpustakaan</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #FFFBF7; color: #1E293B; display: flex; flex-direction: column; min-height: 100vh; }
        
        .navbar { background-color: #FF758F; padding: 16px 0; position: sticky; top: 0; z-index: 100; }
        .container { width: 90%; max-width: 1100px; margin: 0 auto; }
        .nav-wrap { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .brand { font-weight: 700; font-size: 19px; color: #FFFFFF; text-decoration: none; }
        .nav-links { display: flex; align-items: center; gap: 24px; flex-wrap: wrap; }
        .nav-links a { text-decoration: none; color: #FFE5EC; font-size: 14px; font-weight: 500; }
        .nav-links a:hover, .nav-links a.active { color: #FFFFFF; font-weight: 700; }
        .btn-login-nav { background-color: #FFFFFF; color: #FF4D6D !important; padding: 8px 18px; border-radius: 6px; font-weight: 700 !important; }
        .btn-login-nav:hover { background-color: #FEF3C7; color: #92400E !important; }

        .wave-banner { background: linear-gradient(90deg, #FFE5EC 0%, #FFF3B0 100%); height: 90px; border-bottom-left-radius: 50% 25px; border-bottom-right-radius: 50% 25px; margin-bottom: 30px; }
        .main-content { flex: 1; margin-bottom: 50px; }

        .grid-buku { display: grid; grid-template-columns: repeat(auto-fill, minmax(235px, 1fr)); gap: 22px; }
        .card { background: #FFFFFF; border: 1px solid #FFE5EC; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .card img { width: 100%; height: 240px; object-fit: cover; }
        .no-img { width: 100%; height: 240px; background: #FFE5EC; color: #FF4D6D; display: flex; align-items: center; justify-content: center; font-weight: 600; }
        .card-body { padding: 16px; }
        .badge-tahun { background-color: #FEF3C7; color: #B45309; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 12px; display: inline-block; margin-bottom: 8px; }
        .judul { font-size: 16px; font-weight: 700; color: #1E293B; margin-bottom: 6px; }
        .info { font-size: 13px; color: #64748B; margin-bottom: 3px; }

        .footer { background: #FFFFFF; border-top: 1px solid #FFE5EC; padding: 18px; text-align: center; font-size: 13px; color: #64748B; margin-top: auto; }
    </style>
    @yield('styles')
</head>
<body>

    <nav class="navbar">
        <div class="container nav-wrap">
            <a href="{{ route('landing') }}" class="brand">Perpustakaan</a>
            <div class="nav-links">
                <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('koleksi') }}" class="{{ request()->routeIs('koleksi') ? 'active' : '' }}">Koleksi</a>
                <a href="{{ route('layanan') }}" class="{{ request()->routeIs('layanan') ? 'active' : '' }}">Layanan</a>
                <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil') ? 'active' : '' }}">Profil Developer</a>
                @auth
                    <a href="{{ route('buku.index') }}" class="btn-login-nav">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="btn-login-nav">Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="wave-banner"></div>

    <div class="container main-content">
        @yield('content')
    </div>

    <footer class="footer">
        UAS Rekayasa Web - Latifah Qolbi Rahmaniah (251011700521)
    </footer>

    @yield('scripts')
</body>
</html>
