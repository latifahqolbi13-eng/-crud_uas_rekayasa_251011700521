<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Buku</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #FEF3C7; min-height: 100vh; padding: 30px 15px; display: flex; justify-content: center; align-items: flex-start; }
        .form-card { background: #FFFFFF; border: 2px solid #FFE5EC; border-radius: 16px; width: 100%; max-width: 520px; overflow: hidden; box-shadow: 0 6px 20px rgba(0,0,0,0.05); }
        .card-header { background-color: #FF758F; color: #FFFFFF; padding: 18px 24px; font-size: 17px; font-weight: 700; }
        .card-body { padding: 24px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 10px 14px; border: 2px solid #FDE68A; border-radius: 8px; font-size: 14px; outline: none; }
        .form-group input:focus { border-color: #FF758F; }
        .error-text { color: #DC2626; font-size: 12px; margin-top: 4px; }
        .btn-group { display: flex; justify-content: space-between; margin-top: 22px; }
        .btn { padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; }
        .btn-secondary { background-color: #64748B; color: #FFFFFF; }
        .btn-pink { background-color: #FF758F; color: #FFFFFF; }
        .btn-pink:hover { background-color: #FF4D6D; }
    </style>
</head>
<body>
    <div class="form-card">
        <div class="card-header">Edit Data Buku</div>
        <div class="card-body">
            <form action="{{ route('buku.update', $buku->id_buku) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Gambar Sampul (Kosongkan jika tidak diganti)</label>
                    <input type="file" name="gambar">
                    @if($buku->gambar)
                        <img src="{{ asset('storage/' . $buku->gambar) }}" width="80" style="margin-top:8px; border-radius:6px;">
                    @endif
                    @error('gambar')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul_buku" value="{{ old('judul_buku', $buku->judul_buku) }}">
                    @error('judul_buku')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Penulis</label>
                    <input type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}">
                    @error('penulis')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}">
                    @error('penerbit')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}">
                    @error('tahun_terbit')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="btn-group">
                    <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-pink">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
