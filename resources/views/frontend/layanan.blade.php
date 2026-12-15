@extends('frontend.layout')

@section('title', 'Layanan')

@section('styles')
<style>
    .layanan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-top: 20px; margin-bottom: 35px; }
    .layanan-card { background: #FFFFFF; border: 2px solid #FFE5EC; border-radius: 14px; padding: 24px; }
    .badge-num { background-color: #FDE68A; color: #92400E; font-weight: 700; font-size: 12px; padding: 4px 10px; border-radius: 12px; display: inline-block; margin-bottom: 12px; }
    .layanan-card h3 { font-size: 18px; color: #FF4D6D; margin-bottom: 8px; }
    .layanan-card p { font-size: 14px; color: #64748B; line-height: 1.6; }

    .info-box { background-color: #FFFFFF; border: 2px solid #FDE68A; border-radius: 14px; padding: 24px; display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px; }
    .info-box h4 { color: #1E293B; font-size: 16px; margin-bottom: 10px; }
    .info-list { list-style: none; font-size: 14px; color: #64748B; line-height: 1.8; }
    .info-list strong { color: #FF4D6D; }
</style>
@endsection

@section('content')
    <h2>Layanan Perpustakaan Digital</h2>
    <p style="color:#64748B; margin-top:6px;">Fasilitas informasi yang tersedia bagi pengunjung perpustakaan.</p>

    <div class="layanan-grid">
        <div class="layanan-card">
            <span class="badge-num">01</span>
            <h3>Katalog Buku Online</h3>
            <p>Memudahkan pengunjung menelusuri daftar buku berdasarkan judul, penulis, maupun penerbit secara cepat.</p>
        </div>
        <div class="layanan-card">
            <span class="badge-num">02</span>
            <h3>Pembaruan Data Real-Time</h3>
            <p>Seluruh koleksi buku dikelola dan diperbarui secara berkala oleh petugas melalui halaman administrator.</p>
        </div>
        <div class="layanan-card">
            <span class="badge-num">03</span>
            <h3>Akses Terbuka</h3>
            <p>Halaman katalog dapat diakses kapan saja secara gratis tanpa perlu melakukan pendaftaran atau login.</p>
        </div>
    </div>

    <div class="info-box">
        <div>
            <h4>Jam Operasional Perpustakaan</h4>
            <ul class="info-list">
                <li><strong>Senin – Jumat:</strong> 08.00 – 16.00 WIB</li>
                <li><strong>Sabtu:</strong> 08.00 – 13.00 WIB</li>
                <li><strong>Minggu & Hari Libur:</strong> Tutup (Katalog Online tetap aktif 24 jam)</li>
            </ul>
        </div>
        <div>
            <h4>Ketentuan Peminjaman Buku</h4>
            <ul class="info-list">
                <li>Menunjukkan Kartu Tanda Mahasiswa (KTM) yang masih aktif.</li>
                <li>Maksimal peminjaman sebanyak <strong>2 buku</strong> dengan durasi <strong>7 hari</strong>.</li>
                <li>Menjaga kebersihan dan keutuhan fisik buku selama masa peminjaman.</li>
            </ul>
        </div>
    </div>
@endsection
