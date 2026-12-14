<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ProdukController extends Controller
{
    // Helper untuk menghitung status kedaluwarsa
    private function hitungStatus($produks)
    {
        $hari_ini = Carbon::today();
        foreach ($produks as $item) {
            $tgl_exp = Carbon::parse($item->ex_date);
            $selisih = $hari_ini->diffInDays($tgl_exp, false);

            if ($selisih < 0) {
                $item->status = 'Expired';
                $item->warna = 'danger';
            } elseif ($selisih <= 30) {
                $item->status = 'Hampir Expired';
                $item->warna = 'warning';
            } else {
                $item->status = 'Aman';
                $item->warna = 'success';
            }
            $item->sisa_hari = $selisih;
        }
        return $produks;
    }

    // 1. Menu Dashboard (Rangkuman & Peringatan)
    public function dashboard()
    {
        $produks = $this->hitungStatus(Produk::orderBy('ex_date', 'asc')->get());
        $total = $produks->count();
        $aman = $produks->where('status', 'Aman')->count();
        $hampir = $produks->where('status', 'Hampir Expired')->count();
        $expired = $produks->where('status', 'Expired')->count();

        $peringatanProduks = $produks->whereIn('status', ['Expired', 'Hampir Expired']);

        return view('pages.dashboard', compact('total', 'aman', 'hampir', 'expired', 'peringatanProduks'));
    }

    // 2. Menu Admin & Pengguna
    public function adminPanel()
    {
        $users = User::orderBy('role', 'asc')->get();
        $jumlahAdmin = User::where('role', 'admin')->count();
        return view('pages.admin', compact('users', 'jumlahAdmin'));
    }

    // Fitur Angkat Admin via Email Terdaftar (Batas Maksimal 3 Admin)
    public function angkatAdmin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $jumlahAdmin = User::where('role', 'admin')->count();
        if ($jumlahAdmin >= 3) {
            return back()->with('error', 'Batas maksimal Admin adalah 3 orang! Tidak dapat menambah Admin lagi.');
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('error', 'Email tersebut belum terdaftar di sistem. Pengguna harus Register terlebih dahulu.');
        }

        if ($user->role === 'admin') {
            return back()->with('error', 'Pengguna dengan email ini sudah menjadi Admin.');
        }

        $user->update(['role' => 'admin']);
        return back()->with('success', $user->name . ' berhasil dijadikan Admin.');
    }

    // Fitur Mengeluarkan / Menghapus User (Khusus Admin)
    public function hapusUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengeluarkan akun Anda sendiri.');
        }

        $user->delete();
        return back()->with('success', 'Pengguna ' . $user->name . ' berhasil dikeluarkan dari sistem.');
    }

    // 3. Submenu Data Reminder -> Data Produk (INI YANG TADI HILANG)
    public function index()
    {
        $produks = $this->hitungStatus(Produk::orderBy('ex_date', 'asc')->get());
        $total = $produks->count();
        $aman = $produks->where('status', 'Aman')->count();
        $hampir = $produks->where('status', 'Hampir Expired')->count();
        $expired = $produks->where('status', 'Expired')->count();

        return view('produk.index', compact('produks', 'total', 'aman', 'hampir', 'expired'));
    }

    // Halaman Detail Produk (Bisa dilihat Admin & User)
    public function show($id)
    {
        $produk = Produk::findOrFail($id);
        $this->hitungStatus(collect([$produk]));
        return view('produk.detail', compact('produk'));
    }

       // 4. Halaman Menu (Katalog Kategori & Ringkasan per Tipe Barang)
    public function menuLain()
    {
        $produks = Produk::all();
        $kategoriRingkasan = $produks->groupBy('tipe_barang')->map(function ($items) {
            return $items->count();
        });

        return view('pages.menu', compact('kategoriRingkasan', 'produks'));
    }

    // 5. Halaman Monitoring (Pusat Pantauan Kritis & Tindakan Lanjut)
    public function monitoring()
    {
        $semuaProduk = $this->hitungStatus(Produk::orderBy('ex_date', 'asc')->get());
        
        $sudahExpired = $semuaProduk->where('status', 'Expired');
        $hampirExpired = $semuaProduk->where('status', 'Hampir Expired');

        return view('pages.monitoring', compact('sudahExpired', 'hampirExpired'));
    }

    // Simpan Produk Baru + Upload Dokumen Maksimal 100 MB (Khusus Admin)
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'ex_date' => 'required|date',
            'tipe_barang' => 'nullable|string|max:100',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:102400',
        ]);

        $pathDokumen = null;
        if ($request->hasFile('file_dokumen')) {
            $file = $request->file('file_dokumen');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $pathDokumen = $file->storeAs('dokumen_produk', $namaFile, 'public');
        }

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'ex_date' => $request->ex_date,
            'tipe_barang' => $request->tipe_barang ?? 'Reagen',
            'file_dokumen' => $pathDokumen,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk kimia berhasil disimpan.');
    }

    // Update Produk + Ganti Dokumen jika ada (Khusus Admin)
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'ex_date' => 'required|date',
            'tipe_barang' => 'nullable|string|max:100',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:102400',
        ]);

        $produk = Produk::findOrFail($id);
        $pathDokumen = $produk->file_dokumen;

        if ($request->hasFile('file_dokumen')) {
            if ($produk->file_dokumen && Storage::disk('public')->exists($produk->file_dokumen)) {
                Storage::disk('public')->delete($produk->file_dokumen);
            }
            $file = $request->file('file_dokumen');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $pathDokumen = $file->storeAs('dokumen_produk', $namaFile, 'public');
        }

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'ex_date' => $request->ex_date,
            'tipe_barang' => $request->tipe_barang ?? 'Reagen',
            'file_dokumen' => $pathDokumen,
        ]);

        return redirect()->route('produk.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    // Hapus Produk beserta File Dokumennya (Khusus Admin)
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->file_dokumen && Storage::disk('public')->exists($produk->file_dokumen)) {
            Storage::disk('public')->delete($produk->file_dokumen);
        }

        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
