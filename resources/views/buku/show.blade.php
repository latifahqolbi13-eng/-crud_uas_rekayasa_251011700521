<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #FEF3C7; min-height: 100vh; padding: 30px 15px; display: flex; justify-content: center; align-items: flex-start; }
        .detail-card { background: #FFFFFF; border: 2px solid #FFE5EC; border-radius: 16px; width: 100%; max-width: 500px; overflow: hidden; box-shadow: 0 6px 20px rgba(0,0,0,0.05); }
        .card-header { background-color: #FF758F; color: #FFFFFF; padding: 18px 24px; font-size: 17px; font-weight: 700; }
        .card-body { padding: 24px; }
        .cover-box { text-align: center; margin-bottom: 18px; }
        .cover-box img { max-height: 240px; border-radius: 10px; border: 1px solid #FFE5EC; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
        th, td { border: 1px solid #FFE5EC; padding: 10px 12px; text-align: left; }
        th { background-color: #FDF2F8; color: #831843; width: 140px; }
        .btn-secondary { display: inline-block; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; background-color: #64748B; color: #FFFFFF; }
    </style>
</head>
<body>
    <div class="detail-card">
        <div class="card-header">Detail Buku #{{ $buku->id_buku }}</div>
        <div class="card-body">
            @if($buku->gambar)
                <div class="cover-box">
                    <img src="{{ asset('storage/' . $buku->gambar) }}" alt="{{ $buku->judul_buku }}">
                </div>
            @endif
            <table>
                <tr><th>ID Buku</th><td>{{ $buku->id_buku }}</td></tr>
                <tr><th>Judul Buku</th><td>{{ $buku->judul_buku }}</td></tr>
                <tr><th>Penulis</th><td>{{ $buku->penulis }}</td></tr>
                <tr><th>Penerbit</th><td>{{ $buku->penerbit }}</td></tr>
                <tr><th>Tahun Terbit</th><td>{{ $buku->tahun_terbit }}</td></tr>
            </table>
            <a href="{{ route('buku.index') }}" class="btn-secondary">Kembali</a>
        </div>
    </div>
</body>
</html>
