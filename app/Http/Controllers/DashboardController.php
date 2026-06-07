<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Kehadiran;
use App\Models\Pembayaran;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalAnggota = Anggota::count();
        $hadirHariIni = Kehadiran::whereDate('tanggal', today())->where('status', 'hadir')->count();
        $belumLunas = Pembayaran::where('status', 'belum_lunas')->count();
        $totalKas = Pembayaran::where('status', 'lunas')->sum('jumlah');

        $anggotaTerbaru = Anggota::latest()->limit(5)->get();
        $kehadiranTerbaru = Kehadiran::with('anggota')->latest('tanggal')->limit(5)->get();
        $pembayaranTerbaru = Pembayaran::with('anggota')->latest('tanggal_bayar')->limit(5)->get();

        return view('dashboard.index', compact(
            'totalAnggota',
            'hadirHariIni',
            'belumLunas',
            'totalKas',
            'anggotaTerbaru',
            'kehadiranTerbaru',
            'pembayaranTerbaru'
        ));
    }
}
