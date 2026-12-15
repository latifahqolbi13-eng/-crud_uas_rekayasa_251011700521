@extends('frontend.layout')

@section('title', 'Profil Developer')

@section('styles')
<style>
    .profil-card { background: #FFFFFF; border: 2px solid #FFE5EC; border-radius: 18px; padding: 45px 30px; max-width: 720px; margin: 10px auto; display: flex; align-items: center; gap: 32px; flex-wrap: wrap; justify-content: center; }
    .avatar-circle { width: 160px; height: 160px; border-radius: 50%; background-color: #FF8FA3; border: 6px solid #FEF3C7; object-fit: cover; object-position: top; }
    .profil-info { flex: 1; min-width: 260px; }
    .profil-info h1 { font-size: 26px; color: #1E293B; margin-bottom: 6px; }
    .profil-info .nim { color: #FF4D6D; font-weight: 700; font-size: 15px; margin-bottom: 12px; }
    .profil-info p { color: #64748B; font-size: 14px; line-height: 1.6; margin-bottom: 16px; }
    .tag-skill { display: inline-block; background-color: #FEF3C7; color: #92400E; font-size: 12px; font-weight: 600; padding: 5px 12px; border-radius: 15px; margin-right: 6px; }
</style>
@endsection

@section('content')
    <div class="profil-card">
        <img src="{{ asset('foto/profile.jpeg') }}" alt="Latifah Qolbi Rahmaniah" class="avatar-circle">
        <div class="profil-info">
            <h1>Latifah Qolbi Rahmaniah</h1>
            <div class="nim">NIM 251011700521 &bull; Sistem Informasi S-1</div>
            <p>Mahasiswa Fakultas Ilmu Komputer, Universitas Pamulang. Aplikasi Sistem Informasi Perpustakaan Digital ini dikembangkan sebagai proyek Ujian Akhir Semester (UAS) mata kuliah Rekayasa Web.</p>
            <div>
                <span class="tag-skill">Laravel 12+</span>
                <span class="tag-skill">PHP & MySQL</span>
                <span class="tag-skill">HTML & CSS</span>
            </div>
        </div>
    </div>
@endsection
