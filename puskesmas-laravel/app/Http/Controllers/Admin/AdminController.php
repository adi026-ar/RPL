<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPasien = Pasien::count();
        $totalDokter = Dokter::where('status', 'aktif')->count();
        $pendaftaranHariIni = Pendaftaran::whereDate('tanggal_daftar', today())->count();
        $totalObat = Obat::count();

        $pendaftaranTerbaru = Pendaftaran::with(['pasien.user', 'dokter.user'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPasien',
            'totalDokter',
            'pendaftaranHariIni',
            'totalObat',
            'pendaftaranTerbaru'
        ));
    }

    // CRUD Dokter
    public function dokterIndex()
    {
        $dokters = Dokter::with('user')->latest()->paginate(10);
        return view('admin.dokter.index', compact('dokters'));
    }

    public function dokterCreate()
    {
        return view('admin.dokter.create');
    }

    public function dokterStore(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:6',
            'email' => 'nullable|email|max:100',
            'spesialisasi' => 'nullable|string|max:100',
            'no_telepon' => 'nullable|string|max:20',
            'jadwal_praktik' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'nama_lengkap' => $request->nama_lengkap,
                'email' => $request->email,
                'role' => 'dokter',
            ]);

            Dokter::create([
                'user_id' => $user->id,
                'spesialisasi' => $request->spesialisasi,
                'no_telepon' => $request->no_telepon,
                'jadwal_praktik' => $request->jadwal_praktik,
                'status' => 'aktif',
            ]);

            DB::commit();

            return redirect()->route('admin.dokter.index')
                ->with('success', 'Dokter berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan.'])->withInput();
        }
    }

    public function dokterEdit(Dokter $dokter)
    {
        return view('admin.dokter.edit', compact('dokter'));
    }

    public function dokterUpdate(Request $request, Dokter $dokter)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'spesialisasi' => 'nullable|string|max:100',
            'no_telepon' => 'nullable|string|max:20',
            'jadwal_praktik' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $dokter->user->update([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
        ]);

        $dokter->update([
            'spesialisasi' => $request->spesialisasi,
            'no_telepon' => $request->no_telepon,
            'jadwal_praktik' => $request->jadwal_praktik,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil diupdate!');
    }

    public function dokterDestroy(Dokter $dokter)
    {
        $dokter->user->delete();
        return redirect()->route('admin.dokter.index')
            ->with('success', 'Dokter berhasil dihapus!');
    }

    // CRUD Pasien
    public function pasienIndex()
    {
        $pasiens = Pasien::with('user')->latest()->paginate(10);
        return view('admin.pasien.index', compact('pasiens'));
    }

    public function pasienShow(Pasien $pasien)
    {
        $pasien->load(['user', 'rekamMedis.dokter.user']);
        return view('admin.pasien.show', compact('pasien'));
    }

    public function pasienDestroy(Pasien $pasien)
    {
        $pasien->user->delete();
        return redirect()->route('admin.pasien.index')
            ->with('success', 'Pasien berhasil dihapus!');
    }

    // CRUD Obat
    public function obatIndex()
    {
        $obats = Obat::latest()->paginate(10);
        return view('admin.obat.index', compact('obats'));
    }

    public function obatCreate()
    {
        return view('admin.obat.create');
    }

    public function obatStore(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:100',
            'jenis' => 'nullable|string|max:50',
            'satuan' => 'nullable|string|max:20',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        Obat::create($request->all());

        return redirect()->route('admin.obat.index')
            ->with('success', 'Obat berhasil ditambahkan!');
    }

    public function obatEdit(Obat $obat)
    {
        return view('admin.obat.edit', compact('obat'));
    }

    public function obatUpdate(Request $request, Obat $obat)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:100',
            'jenis' => 'nullable|string|max:50',
            'satuan' => 'nullable|string|max:20',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $obat->update($request->all());

        return redirect()->route('admin.obat.index')
            ->with('success', 'Obat berhasil diupdate!');
    }

    public function obatDestroy(Obat $obat)
    {
        $obat->delete();
        return redirect()->route('admin.obat.index')
            ->with('success', 'Obat berhasil dihapus!');
    }

    // Laporan
    public function laporanPendaftaran(Request $request)
    {
        $tanggalMulai = $request->tanggal_mulai ?? today()->startOfMonth();
        $tanggalAkhir = $request->tanggal_akhir ?? today();

        $pendaftarans = Pendaftaran::with(['pasien.user', 'dokter.user'])
            ->whereBetween('tanggal_daftar', [$tanggalMulai, $tanggalAkhir])
            ->latest()
            ->get();

        return view('admin.laporan.pendaftaran', compact('pendaftarans', 'tanggalMulai', 'tanggalAkhir'));
    }
}
