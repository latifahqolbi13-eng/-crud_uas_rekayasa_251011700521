<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Data Buku</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #FFFBF7; color: #1E293B; display: flex; min-height: 100vh; }

        .sidebar { width: 240px; background-color: #2A3042; color: #A6B0CF; display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar-brand { padding: 20px 24px; color: #FFFFFF; font-size: 18px; font-weight: 800; letter-spacing: 0.5px; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .sidebar-brand span { color: #FF8FA3; }
        .menu-label { padding: 20px 24px 8px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #6A7187; }
        .sidebar-menu { list-style: none; }
        .sidebar-menu a { display: block; padding: 12px 24px; color: #A6B0CF; text-decoration: none; font-size: 14px; transition: 0.2s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { color: #FFFFFF; background-color: rgba(255, 117, 143, 0.18); border-left: 3px solid #FF758F; }

        .main-wrapper { flex: 1; display: flex; flex-direction: column; overflow-x: hidden; }
        .topbar { background-color: #FFFFFF; height: 65px; padding: 0 28px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #FFE5EC; }
        .topbar-search { background-color: #FFF5F7; border: 1px solid #FFE5EC; padding: 8px 16px; border-radius: 20px; font-size: 13px; width: 240px; outline: none; }
        .topbar-search:focus { border-color: #FF758F; }
        .topbar-right { display: flex; align-items: center; gap: 14px; }
        .admin-name { font-size: 13px; font-weight: 600; color: #475569; }
        .btn-logout { background-color: #FF758F; color: #FFFFFF; border: none; padding: 7px 14px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; }
        .btn-logout:hover { background-color: #FF4D6D; }

        .content { padding: 24px 28px; flex: 1; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .page-header h1 { font-size: 16px; font-weight: 700; text-transform: uppercase; color: #1E293B; }
        .breadcrumb { font-size: 12px; color: #64748B; }

        .card { background: #FFFFFF; border: 1px solid #FFE5EC; border-radius: 10px; padding: 22px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
        .card-title-pink { color: #FF4D6D; font-size: 15px; font-weight: 700; margin-bottom: 14px; }
        .action-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
        .btn-group-top { display: flex; gap: 8px; }
        .btn { padding: 7px 14px; border-radius: 5px; font-size: 12px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; display: inline-block; }
        .btn-add { background-color: #FF758F; color: #FFFFFF; }
        .btn-add:hover { background-color: #FF4D6D; }
        .btn-pdf { background-color: #FDE68A; color: #92400E; }
        .btn-pdf:hover { background-color: #FCD34D; }
        .btn-detail { background-color: #38BDF8; color: #FFFFFF; padding: 5px 10px; }
        .btn-edit { background-color: #FDE68A; color: #92400E; padding: 5px 10px; }
        .btn-delete { background-color: #EF4444; color: #FFFFFF; padding: 5px 10px; }

        .table-tools { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; font-size: 13px; color: #64748B; flex-wrap: wrap; gap: 10px; }
        .table-search { padding: 6px 12px; border: 1px solid #FDE68A; border-radius: 5px; font-size: 13px; outline: none; }
        .table-search:focus { border-color: #FF758F; }

        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { background-color: #FF8FA3; color: #FFFFFF; text-align: left; padding: 11px 12px; border-bottom: 2px solid #FF758F; }
        td { padding: 11px 12px; border-bottom: 1px solid #FFE5EC; vertical-align: middle; }
        tr:hover td { background-color: #FFF5F7; }
        .img-thumb { width: 48px; height: 64px; object-fit: cover; border-radius: 4px; }
        .badge-tahun { background-color: #FEF3C7; color: #B45309; padding: 3px 9px; border-radius: 10px; font-weight: 700; font-size: 12px; }
        .alert-success { background-color: #DCFCE7; color: #166534; padding: 10px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }

        .footer-admin { padding: 16px 28px; background: #FFFFFF; border-top: 1px solid #FFE5EC; display: flex; justify-content: space-between; font-size: 12px; color: #64748B; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand">PERPUS <span>UNPAM</span></div>
        <div class="menu-label">Menu</div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('landing') }}">Halaman Publik</a></li>
            <li><a href="{{ route('buku.index') }}" class="active">Data Buku</a></li>
        </ul>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <input type="text" class="topbar-search" id="topSearch" placeholder="Search...">
            <div class="topbar-right">
                <span class="admin-name">{{ Auth::user()->name ?? 'Admin' }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </header>

        <div class="content">
            <div class="page-header">
                <h1>Dashboard</h1>
                <div class="breadcrumb">SI UNPAM / Data Buku</div>
            </div>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-title-pink">Data Buku Perpustakaan</div>
                
                <div class="action-bar">
                    <div class="btn-group-top">
                        <a href="{{ route('buku.create') }}" class="btn btn-add">+ Add Data</a>
                        <a href="{{ route('buku.pdf') }}" class="btn btn-pdf">Export PDF</a>
                    </div>
                </div>

                <div class="table-tools">
                    <div>Showing <strong>{{ $bukus->count() }}</strong> entries</div>
                    <div>Search: <input type="text" id="tableSearch" class="table-search"></div>
                </div>

                <div style="overflow-x:auto;">
                    <table id="tabelBuku">
                        <thead>
                            <tr>
                                <th>ID Buku</th>
                                <th>Gambar</th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Penerbit</th>
                                <th>Tahun Terbit</th>
                                <th width="165">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bukus as $buku)
                                <tr>
                                    <td>{{ $buku->id_buku }}</td>
                                    <td>
                                        @if($buku->gambar)
                                            <img src="{{ asset('storage/' . $buku->gambar) }}" class="img-thumb" alt="Cover">
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td><strong>{{ $buku->judul_buku }}</strong></td>
                                    <td>{{ $buku->penulis }}</td>
                                    <td>{{ $buku->penerbit }}</td>
                                    <td><span class="badge-tahun">{{ $buku->tahun_terbit }}</span></td>
                                    <td>
                                        <a href="{{ route('buku.show', $buku->id_buku) }}" class="btn btn-detail">Detail</a>
                                        <a href="{{ route('buku.edit', $buku->id_buku) }}" class="btn btn-edit">Edit</a>
                                        <form action="{{ route('buku.destroy', $buku->id_buku) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align:center; padding:20px; color:#64748B;">Belum ada data buku.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <footer class="footer-admin">
            <span>2026 &copy; Perpustakaan Digital</span>
            <span>Universitas Pamulang - 251011700521</span>
        </footer>
    </div>

    <script>
        function filterTable(keyword) {
            let kata = keyword.toLowerCase();
            document.querySelectorAll('#tabelBuku tbody tr').forEach(function(row) {
                row.style.display = row.innerText.toLowerCase().includes(kata) ? '' : 'none';
            });
        }
