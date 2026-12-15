<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan - Latifah Qolbi Rahmaniah</title>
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

        .wave-banner { background: linear-gradient(90deg, #FFE5EC 0%, #FFF3B0 100%); height: 100px; border-bottom-left-radius: 50% 25px; border-bottom-right-radius: 50% 25px; }

        .hero-profile { display: flex; align-items: center; justify-content: center; gap: 32px; margin-top: -45px; margin-bottom: 45px; flex-wrap: wrap; text-align: left; }
        .avatar-circle { width: 150px; height: 150px; border-radius: 50%; background-color: #FF8FA3; border: 6px solid #FFFFFF; box-shadow: 0 8px 20px rgba(255, 117, 143, 0.2); object-fit: cover; object-position: top; }
        .hero-text h1 { font-size: 28px; font-weight: 800; color: #1E293B; margin-bottom: 6px; }
        .hero-text .subtitle { color: #FF4D6D; font-size: 15px; font-weight: 600; margin-bottom: 6px; }
        .hero-text .desc { color: #64748B; font-size: 14px; margin-bottom: 16px; }
        .btn-detail-hero { display: inline-block; background-color: #FF758F; color: #FFFFFF; padding: 10px 22px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; }
        .btn-detail-hero:hover { background-color: #FF4D6D; }

        .katalog-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 15px; border-top: 1px solid #FFE5EC; padding-top: 35px; }
        .katalog-header h2 { font-size: 20px; color: #1E293B; }
        .search-box { padding: 10px 16px; border: 2px solid #FDE68A; border-radius: 8px; width: 280px; font-size: 14px; outline: none; }
        .search-box:focus { border-color: #FF758F; }

        .grid-buku { display: grid; grid-template-columns: repeat(auto-fill, minmax(235px, 1fr)); gap: 22px; margin-bottom: 50px; }
        .card { background: #FFFFFF; border: 1px solid #FFE5EC; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .card img { width: 100%; height: 240px; object-fit: cover; }
        .no-img { width: 100%; height: 240px; background: #FFE5EC; color: #FF4D6D; display: flex; align-items: center; justify-content: center; font-weight: 600; }
        .card-body { padding: 16px; }
        .badge-tahun { background-color: #FEF3C7; color: #B45309; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 12px; display: inline-block; margin-bottom: 8px; }
        .judul { font-size: 16px; font-weight: 700; color: #1E293B; margin-bottom: 6px; }
        .info { font-size: 13px; color: #64748B; margin-bottom: 3px; }

        .layanan-section { margin-bottom: 45px; border-top: 1px solid #FFE5EC; padding-top: 35px; }
        .layanan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-top: 18px; }
        .layanan-card { background: #FFFFFF; border: 1px solid #FFE5EC; border-radius: 12px; padding: 20px; }
        .layanan-card h3 { font-size: 16px; color: #FF4D6D; margin-bottom: 6px; }
        .layanan-card p { font-size: 13px; color: #64748B; line-height: 1.5; }

        .footer { background: #FFFFFF; border-top: 1px solid #FFE5EC; padding: 18px; text-align: center; font-size: 13px; color: #64748B; margin-top: auto; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="container nav-wrap">
            <a href="{{ route('landing') }}" class="brand">Perpustakaan</a>
            <div class="nav-links">
                <a href="#beranda" class="active">Beranda</a>
                <a href="#koleksi">Koleksi</a>
                <a href="#layanan">Layanan</a>
                <a href="#profil">Profil Developer</a>
                @auth
                    <a href="{{ route('buku.index') }}" class="btn-login-nav">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="btn-login-nav">Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="wave-banner" id="beranda"></div>

    <div class="container">
        <div class="hero-profile" id="profil">
            <img src="{{ asset('foto/profile.jpeg') }}" alt="Latifah Qolbi Rahmaniah" class="avatar-circle">
            <div class="hero-text">
                <h1>Latifah Qolbi Rahmaniah</h1>
                <div class="subtitle">NIM 251011700521 &bull; Sistem Informasi S-1, Universitas Pamulang</div>
                <div class="desc">Pengembang Sistem Informasi Katalog & Data Buku Perpustakaan</div>
                <a href="#koleksi" class="btn-detail-hero">Lihat Koleksi Buku &rarr;</a>
            </div>
        </div>

        <div class="katalog-header" id="koleksi">
            <h2>Koleksi Buku Perpustakaan ({{ $bukus->count() }})</h2>
            <input type="text" id="cariBuku" class="search-box" placeholder="Cari judul buku atau penulis...">
        </div>

        <div class="grid-buku">
            @forelse($bukus as $buku)
                <div class="card item-buku">
                    @if($buku->gambar)
                        <img src="{{ asset('storage/' . $buku->gambar) }}" alt="{{ $buku->judul_buku }}">
                    @else
                        <div class="no-img">Tidak Ada Gambar</div>
                    @endif
                    <div class="card-body">
                        <span class="badge-tahun">{{ $buku->tahun_terbit }}</span>
                        <div class="judul">{{ $buku->judul_buku }}</div>
                        <div class="info">Penulis: {{ $buku->penulis }}</div>
                        <div class="info">Penerbit: {{ $buku->penerbit }}</div>
                    </div>
                </div>
            @empty
                <p style="color:#64748B;">Belum ada data buku yang ditambahkan.</p>
            @endforelse
        </div>

        <div class="layanan-section" id="layanan">
            <h2 style="font-size: 20px; color: #1E293B;">Layanan Perpustakaan</h2>
            <div class="layanan-grid">
                <div class="layanan-card">
                    <h3>Katalog Online</h3>
                    <p>Pencarian koleksi buku berdasarkan judul, penulis, dan penerbit secara cepat.</p>
                </div>
                <div class="layanan-card">
                    <h3>Informasi Terkini</h3>
                    <p>Data buku selalu diperbarui langsung oleh petugas perpustakaan melalui sistem.</p>
                </div>
                <div class="layanan-card">
                    <h3>Akses Mudah</h3>
                    <p>Pengunjung dapat melihat daftar buku kapan saja tanpa perlu membuat akun.</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        UAS Rekayasa Web - Latifah Qolbi Rahmaniah (251011700521)
    </footer>

    <script>
        document.getElementById('cariBuku').addEventListener('keyup', function() {
            let kata = this.value.toLowerCase();
            document.querySelectorAll('.item-buku').forEach(function(card) {
                card.style.display = card.innerText.toLowerCase().includes(kata) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
