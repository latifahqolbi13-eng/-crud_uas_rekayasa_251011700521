@extends('frontend.layout')

@section('title', 'Beranda')

@section('styles')
<style>
    .hero-box { background-color: #FFFFFF; border: 2px solid #FFE5EC; border-radius: 18px; padding: 40px 30px; text-align: center; margin-bottom: 40px; }
    .hero-box h1 { font-size: 30px; color: #1E293B; margin-bottom: 10px; }
    .hero-box p { color: #64748B; max-width: 550px; margin: 0 auto 22px; font-size: 15px; }
    .btn-pink { display: inline-block; background-color: #FF758F; color: #FFFFFF; padding: 10px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; }
    .btn-pink:hover { background-color: #FF4D6D; }
    .section-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .link-all { color: #FF4D6D; text-decoration: none; font-size: 14px; font-weight: 600; }
</style>
@endsection

@section('content')
    <div class="hero-box">
        <h1>Selamat Datang di Perpustakaan Digital</h1>
        <p>Temukan koleksi buku terbaru lengkap dengan informasi penulis, penerbit, dan tahun terbit secara mudah.</p>
        <a href="{{ route('koleksi') }}" class="btn-pink">Jelajahi Semua Koleksi &rarr;</a>
    </div>

    <div class="section-head">
        <h2>Buku Terbaru</h2>
        <a href="{{ route('koleksi') }}" class="link-all">Lihat Semua &rarr;</a>
    </div>

    <div class="grid-buku">
        @forelse($bukus as $buku)
            <div class="card">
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
@endsection
