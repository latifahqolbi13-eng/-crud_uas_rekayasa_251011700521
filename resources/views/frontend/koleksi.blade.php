@extends('frontend.layout')

@section('title', 'Koleksi Buku')

@section('styles')
<style>
    .katalog-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 15px; }
    .search-box { padding: 10px 16px; border: 2px solid #FDE68A; border-radius: 8px; width: 280px; font-size: 14px; outline: none; }
    .search-box:focus { border-color: #FF758F; }
</style>
@endsection

@section('content')
    <div class="katalog-header">
        <h2>Semua Koleksi Buku ({{ $bukus->count() }})</h2>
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
@endsection

@section('scripts')
<script>
    document.getElementById('cariBuku').addEventListener('keyup', function() {
        let kata = this.value.toLowerCase();
        document.querySelectorAll('.item-buku').forEach(function(card) {
            card.style.display = card.innerText.toLowerCase().includes(kata) ? '' : 'none';
        });
    });
</script>
@endsection
