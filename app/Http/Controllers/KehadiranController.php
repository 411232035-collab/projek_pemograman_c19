<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Kehadiran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KehadiranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Kehadiran::with('anggota')->orderBy('tanggal', 'desc');

        if ($request->has('anggota_id') && $request->anggota_id) {
            $query->where('anggota_id', $request->anggota_id);
        }

        if ($request->has('tanggal') && $request->tanggal) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $kehadiran = $query->paginate(10)->withQueryString();
        $anggota = Anggota::all();

        return view('kehadiran.index', compact('kehadiran', 'anggota'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $anggota = Anggota::all();
        return view('kehadiran.create', compact('anggota'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'anggota_id' => 'required|exists:anggota,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,tidak_hadir,sakit,izin',
            'keterangan' => 'nullable|string',
        ], [
            'anggota_id.required' => 'Anggota wajib dipilih.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'status.required' => 'Status kehadiran wajib dipilih.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('kehadiran.create')
                ->withErrors($validator)
                ->withInput();
        }

        Kehadiran::create($validator->validated());

        return redirect()->route('kehadiran.index')
            ->with('success', 'Kehadiran berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kehadiran $kehadiran)
    {
        $kehadiran->load('anggota');
        return view('kehadiran.show', compact('kehadiran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kehadiran $kehadiran)
    {
        $anggota = Anggota::all();
        return view('kehadiran.edit', compact('kehadiran', 'anggota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kehadiran $kehadiran)
    {
        $validator = Validator::make($request->all(), [
            'anggota_id' => 'required|exists:anggota,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,tidak_hadir,sakit,izin',
            'keterangan' => 'nullable|string',
        ], [
            'anggota_id.required' => 'Anggota wajib dipilih.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'status.required' => 'Status kehadiran wajib dipilih.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('kehadiran.edit', $kehadiran->id)
                ->withErrors($validator)
                ->withInput();
        }

        $kehadiran->update($validator->validated());

        return redirect()->route('kehadiran.index')
            ->with('success', 'Kehadiran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kehadiran $kehadiran)
    {
        $kehadiran->delete();

        return redirect()->route('kehadiran.index')
            ->with('success', 'Kehadiran berhasil dihapus.');
    }

    /**
     * Bulk create kehadiran for all anggota.
     */
    public function bulkCreate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,tidak_hadir,sakit,izin',
        ], [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'status.required' => 'Status kehadiran wajib dipilih.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('kehadiran.create')
                ->withErrors($validator)
                ->withInput();
        }

        $anggota = Anggota::all();
        $tanggal = $request->tanggal;
        $status = $request->status;

        foreach ($anggota as $a) {
            Kehadiran::updateOrCreate(
                ['anggota_id' => $a->id, 'tanggal' => $tanggal],
                ['status' => $status]
            );
        }

        return redirect()->route('kehadiran.index')
            ->with('success', 'Kehadiran massal berhasil ditambahkan.');
    }
}
