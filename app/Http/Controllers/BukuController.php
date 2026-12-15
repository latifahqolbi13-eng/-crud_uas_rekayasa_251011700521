<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class BukuController extends Controller
{
    public function beranda()
    {
        $bukus = Buku::latest()->take(4)->get();
        return view('frontend.beranda', compact('bukus'));
    }

    public function koleksi()
    {
        $bukus = Buku::latest()->get();
        return view('frontend.koleksi', compact('bukus'));
    }

    public function layanan()
    {
        return view('frontend.layanan');
    }

    public function profil()
    {
        return view('frontend.profil');
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('buku.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('buku.index');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah!',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('landing');
    }

    public function index()
    {
        $bukus = Buku::latest()->get();
        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'judul_buku' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|numeric',
        ]);

        $data = $request->except('_token');

        if ($request->hasFile('gambar')) {
            DB::statement('ALTER TABLE bukus MODIFY gambar LONGTEXT NULL');
            $file = $request->file('gambar');
            $mime = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $data['gambar'] = 'data:' . $mime . ';base64,' . $base64;
        }

        Buku::create($data);

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil ditambahkan!');
    }

    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.show', compact('buku'));
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'judul_buku' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|numeric',
        ]);

        $data = $request->except(['_token', '_method']);

        if ($request->hasFile('gambar')) {
            DB::statement('ALTER TABLE bukus MODIFY gambar LONGTEXT NULL');
            $file = $request->file('gambar');
            $mime = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $data['gambar'] = 'data:' . $mime . ';base64,' . $base64;
        }

        $buku->update($data);

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus!');
    }

    public function exportPdf()
    {
        $bukus = Buku::all();
        $pdf = Pdf::loadView('buku.pdf', compact('bukus'))->setPaper('a4', 'landscape');
        return $pdf->download('laporan_data_buku_251011700521.pdf');
    }
}
