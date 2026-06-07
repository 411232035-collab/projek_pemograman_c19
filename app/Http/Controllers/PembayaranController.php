<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Pembayaran;
use App\Support\XlsxExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $pembayaran = $this->filteredQuery($request)->paginate(10)->withQueryString();
        $anggota = Anggota::all();
        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $tahun = range(date('Y') - 5, date('Y'));

        return view('pembayaran.index', compact('pembayaran', 'anggota', 'bulan', 'tahun'));
    }

    public function export(Request $request)
    {
        $rows = [[
            'No',
            'Nama Anggota',
            'Periode',
            'Jumlah',
            'Tanggal Bayar',
            'Status',
            'Dibuat',
            'Keterangan',
        ]];

        $this->filteredQuery($request)->get()->each(function (Pembayaran $item, int $index) use (&$rows) {
            $rows[] = [
                $index + 1,
                $item->anggota->nama ?? '-',
                trim($item->bulan . ' ' . $item->tahun),
                'Rp ' . number_format((float) $item->jumlah, 0, ',', '.'),
                $item->tanggal_bayar?->format('d/m/Y') ?? '-',
                ucfirst(str_replace('_', ' ', $item->status)),
                $item->created_at?->format('d/m/Y H:i') ?? '-',
                $item->keterangan ?? '-',
            ];
        });

        $file = XlsxExporter::make($rows);
        $filename = 'transaksi-pembayaran-' . now()->format('Ymd-His') . '.xlsx';

        return response()->download($file, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $anggota = Anggota::all();
        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $tahun = range(date('Y') - 5, date('Y'));

        return view('pembayaran.create', compact('anggota', 'bulan', 'tahun'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'anggota_id' => 'required|exists:anggota,id',
            'jumlah' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'bulan' => 'required|string',
            'tahun' => 'required|integer',
            'status' => 'required|in:lunas,belum_lunas,terlambat',
            'keterangan' => 'nullable|string',
        ], [
            'anggota_id.required' => 'Anggota wajib dipilih.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'tanggal_bayar.required' => 'Tanggal bayar wajib diisi.',
            'bulan.required' => 'Bulan wajib dipilih.',
            'tahun.required' => 'Tahun wajib dipilih.',
            'status.required' => 'Status pembayaran wajib dipilih.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('pembayaran.create')
                ->withErrors($validator)
                ->withInput();
        }

        Pembayaran::create($validator->validated());

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load('anggota');
        return view('pembayaran.show', compact('pembayaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pembayaran $pembayaran)
    {
        $anggota = Anggota::all();
        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $tahun = range(date('Y') - 5, date('Y'));

        return view('pembayaran.edit', compact('pembayaran', 'anggota', 'bulan', 'tahun'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pembayaran $pembayaran)
    {
        $validator = Validator::make($request->all(), [
            'anggota_id' => 'required|exists:anggota,id',
            'jumlah' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'bulan' => 'required|string',
            'tahun' => 'required|integer',
            'status' => 'required|in:lunas,belum_lunas,terlambat',
            'keterangan' => 'nullable|string',
        ], [
            'anggota_id.required' => 'Anggota wajib dipilih.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'tanggal_bayar.required' => 'Tanggal bayar wajib diisi.',
            'bulan.required' => 'Bulan wajib dipilih.',
            'tahun.required' => 'Tahun wajib dipilih.',
            'status.required' => 'Status pembayaran wajib dipilih.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('pembayaran.edit', $pembayaran->id)
                ->withErrors($validator)
                ->withInput();
        }

        $pembayaran->update($validator->validated());

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil dihapus.');
    }

    /**
     * Mark pembayaran as lunas (paid).
     */
    public function markLunas(Pembayaran $pembayaran)
    {
        $pembayaran->update([
            'status' => 'lunas',
            'tanggal_bayar' => now()->toDateString(),
        ]);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil ditandai lunas.');
    }

    /**
     * Auto create pembayaran for all anggota.
     */
    public function autoCreate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jumlah' => 'required|numeric|min:0',
            'bulan' => 'required|string',
            'tahun' => 'required|integer',
            'status' => 'required|in:lunas,belum_lunas,terlambat',
        ], [
            'jumlah.required' => 'Jumlah wajib diisi.',
            'bulan.required' => 'Bulan wajib dipilih.',
            'tahun.required' => 'Tahun wajib dipilih.',
            'status.required' => 'Status pembayaran wajib dipilih.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('pembayaran.create')
                ->withErrors($validator)
                ->withInput();
        }

        $anggota = Anggota::all();
        $jumlah = $request->jumlah;
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $status = $request->status;
        $tanggalBayar = now()->toDateString();

        foreach ($anggota as $a) {
            Pembayaran::updateOrCreate(
                ['anggota_id' => $a->id, 'bulan' => $bulan, 'tahun' => $tahun],
                [
                    'jumlah' => $jumlah,
                    'tanggal_bayar' => $tanggalBayar,
                    'status' => $status,
                ]
            );
        }

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran otomatis berhasil dibuat untuk semua anggota.');
    }

    private function filteredQuery(Request $request)
    {
        $query = Pembayaran::with('anggota')->orderBy('tanggal_bayar', 'desc');

        if ($request->filled('anggota_id')) {
            $query->where('anggota_id', $request->anggota_id);
        }

        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query;
    }
}
