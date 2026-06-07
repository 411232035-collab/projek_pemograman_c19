<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Kehadiran;
use App\Models\Pembayaran;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function dashboard(): View
    {
        $totalAnggota = Anggota::count();
        $hadir = Kehadiran::where('status', 'hadir')->count();
        $izin = Kehadiran::where('status', 'izin')->count();
        $sakit = Kehadiran::where('status', 'sakit')->count();
        $tidakHadir = Kehadiran::where('status', 'tidak_hadir')->count();
        $totalKehadiran = max($hadir + $izin + $sakit + $tidakHadir, 1);

        $kasTerkumpul = Pembayaran::where('status', 'lunas')->sum('jumlah');
        $tagihanAktif = Pembayaran::whereIn('status', ['belum_lunas', 'terlambat'])->sum('jumlah');
        $pembayaranTerbaru = Pembayaran::with('anggota')->latest('tanggal_bayar')->limit(4)->get();

        $grafikKehadiran = [
            ['label' => 'Hadir', 'value' => $hadir, 'percent' => round(($hadir / $totalKehadiran) * 100), 'class' => 'gold'],
            ['label' => 'Izin', 'value' => $izin, 'percent' => round(($izin / $totalKehadiran) * 100), 'class' => 'blue'],
            ['label' => 'Sakit', 'value' => $sakit, 'percent' => round(($sakit / $totalKehadiran) * 100), 'class' => 'red'],
            ['label' => 'Tidak hadir', 'value' => $tidakHadir, 'percent' => round(($tidakHadir / $totalKehadiran) * 100), 'class' => 'gray'],
        ];

        $grafikPembayaran = [
            ['label' => 'Lunas', 'value' => Pembayaran::where('status', 'lunas')->count()],
            ['label' => 'Belum', 'value' => Pembayaran::where('status', 'belum_lunas')->count()],
            ['label' => 'Terlambat', 'value' => Pembayaran::where('status', 'terlambat')->count()],
        ];

        return view('user.dashboard', compact(
            'totalAnggota',
            'kasTerkumpul',
            'tagihanAktif',
            'pembayaranTerbaru',
            'grafikKehadiran',
            'grafikPembayaran'
        ));
    }

    public function pembayaran(): View
    {
        $jumlah = Pembayaran::whereIn('status', ['belum_lunas', 'terlambat'])->latest()->value('jumlah') ?? 50000;
        $virtualAccounts = [
            ['bank' => 'Bank Mandiri', 'code' => '8808', 'number' => '8808 1919 0001 019', 'color' => '#f9c846'],
            ['bank' => 'BCA', 'code' => '3901', 'number' => '3901 1919 0001 019', 'color' => '#1e70d1'],
            ['bank' => 'BRI', 'code' => '1122', 'number' => '1122 1919 0001 019', 'color' => '#0f62a8'],
        ];

        return view('user.pembayaran', compact('jumlah', 'virtualAccounts'));
    }

    public function barcode(): View
    {
        return view('user.barcode', [
            'memberCode' => 'KBGC-C19-ARTA-BASAWA-0019',
            'barcodeNumber' => '19190001019',
        ]);
    }
}
