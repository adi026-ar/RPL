<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\RekamMedis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DokterController extends Controller
{
    public function dashboard()
    {
        $dokter = Auth::user()->dokter;
        
        $antrianHariIni = Pendaftaran::with('pasien.user')
            ->where('dokter_id', $dokter->id)
            ->whereDate('tanggal_daftar', today())
            ->where('status', 'menunggu')
            ->orderBy('no_antrian')
            ->get();

        $sedangDiperiksa = Pendaftaran::with('pasien.user')
            ->where('dokter_id', $dokter->id)
            ->whereDate('tanggal_daftar', today())
            ->where('status', 'diperiksa')
            ->first();

        $selesaiHariIni = Pendaftaran::where('dokter_id', $dokter->id)
            ->whereDate('tanggal_daftar', today())
            ->where('status', 'selesai')
            ->count();

        return view('dokter.dashboard', compact('dokter', 'antrianHariIni', 'sedangDiperiksa', 'selesaiHariIni'));
    }

    public function antrian()
    {
        $dokter = Auth::user()->dokter;

        $antrians = Pendaftaran::with('pasien.user')
            ->where('dokter_id', $dokter->id)
            ->whereDate('tanggal_daftar', today())
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.antrian', compact('antrians'));
    }

    public function panggilPasien(Pendaftaran $pendaftaran)
    {
        // Set semua yang sedang diperiksa jadi menunggu lagi jika ada
        Pendaftaran::where('dokter_id', $pendaftaran->dokter_id)
            ->whereDate('tanggal_daftar', today())
            ->where('status', 'diperiksa')
            ->update(['status' => 'menunggu']);

        $pendaftaran->update(['status' => 'diperiksa']);

        return redirect()->route('dokter.periksa', $pendaftaran)
            ->with('success', 'Pasien dipanggil!');
    }

    public function periksa(Pendaftaran $pendaftaran)
    {
        $pendaftaran->load(['pasien.user', 'pasien.rekamMedis.dokter.user']);
        return view('dokter.periksa', compact('pendaftaran'));
    }

    public function simpanRekamMedis(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            'diagnosa' => 'required|string',
            'tindakan' => 'nullable|string',
            'resep_obat' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        RekamMedis::create([
            'pendaftaran_id' => $pendaftaran->id,
            'pasien_id' => $pendaftaran->pasien_id,
            'dokter_id' => $pendaftaran->dokter_id,
            'tanggal_periksa' => today(),
            'diagnosa' => $request->diagnosa,
            'tindakan' => $request->tindakan,
            'resep_obat' => $request->resep_obat,
            'catatan' => $request->catatan,
        ]);

        $pendaftaran->update(['status' => 'selesai']);

        return redirect()->route('dokter.antrian')
            ->with('success', 'Rekam medis berhasil disimpan!');
    }

    public function riwayatPasien()
    {
        $dokter = Auth::user()->dokter;

        $rekamMedis = RekamMedis::with('pasien.user')
            ->where('dokter_id', $dokter->id)
            ->latest()
            ->paginate(10);

        return view('dokter.riwayat', compact('rekamMedis'));
    }
}
