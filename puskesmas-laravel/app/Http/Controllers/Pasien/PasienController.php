<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PasienController extends Controller
{
    public function dashboard()
    {
        $pasien = Auth::user()->pasien;

        $pendaftaranAktif = Pendaftaran::with('dokter.user')
            ->where('pasien_id', $pasien->id)
            ->whereIn('status', ['menunggu', 'diperiksa'])
            ->latest()
            ->first();

        $riwayatKunjungan = Pendaftaran::with(['dokter.user', 'rekamMedis'])
            ->where('pasien_id', $pasien->id)
            ->where('status', 'selesai')
            ->latest()
            ->take(5)
            ->get();

        return view('pasien.dashboard', compact('pasien', 'pendaftaranAktif', 'riwayatKunjungan'));
    }

    public function daftar()
    {
        $dokters = Dokter::with('user')
            ->where('status', 'aktif')
            ->get();

        return view('pasien.daftar', compact('dokters'));
    }

    public function storeDaftar(Request $request)
    {
        $request->validate([
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal_daftar' => 'required|date|after_or_equal:today',
            'keluhan' => 'required|string',
        ]);

        $pasien = Auth::user()->pasien;

        // Cek apakah sudah daftar di tanggal yang sama dengan dokter yang sama
        $existing = Pendaftaran::where('pasien_id', $pasien->id)
            ->where('dokter_id', $request->dokter_id)
            ->where('tanggal_daftar', $request->tanggal_daftar)
            ->whereIn('status', ['menunggu', 'diperiksa'])
            ->first();

        if ($existing) {
            return back()->withErrors(['error' => 'Anda sudah terdaftar pada tanggal tersebut!'])
                ->withInput();
        }

        $noAntrian = Pendaftaran::generateNoAntrian($request->dokter_id, $request->tanggal_daftar);

        Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $request->dokter_id,
            'tanggal_daftar' => $request->tanggal_daftar,
            'no_antrian' => $noAntrian,
            'keluhan' => $request->keluhan,
            'status' => 'menunggu',
        ]);

        return redirect()->route('pasien.dashboard')
            ->with('success', "Pendaftaran berhasil! Nomor antrian Anda: {$noAntrian}");
    }

    public function batalDaftar(Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->pasien_id !== Auth::user()->pasien->id) {
            abort(403);
        }

        if ($pendaftaran->status !== 'menunggu') {
            return back()->withErrors(['error' => 'Tidak dapat membatalkan pendaftaran!']);
        }

        $pendaftaran->update(['status' => 'batal']);

        return redirect()->route('pasien.dashboard')
            ->with('success', 'Pendaftaran berhasil dibatalkan!');
    }

    public function riwayat()
    {
        $pasien = Auth::user()->pasien;

        $pendaftarans = Pendaftaran::with(['dokter.user', 'rekamMedis'])
            ->where('pasien_id', $pasien->id)
            ->latest()
            ->paginate(10);

        return view('pasien.riwayat', compact('pendaftarans'));
    }

    public function rekamMedis()
    {
        $pasien = Auth::user()->pasien;
        $pasien->load('rekamMedis.dokter.user');

        return view('pasien.rekam-medis', compact('pasien'));
    }

    public function profil()
    {
        $pasien = Auth::user()->pasien;
        return view('pasien.profil', compact('pasien'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);

        $pasien = Auth::user()->pasien;

        Auth::user()->update(['email' => $request->email]);
        $pasien->update([
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
        ]);

        return back()->with('success', 'Profil berhasil diupdate!');
    }
}
