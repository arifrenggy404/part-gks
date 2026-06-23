<?php

namespace App\Http\Controllers;

use App\Models\JadwalPart;
use App\Models\Jemaat;
use App\Models\PelayanFirman;
use App\Models\Pendamping;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class JadwalPartController extends Controller
{
    /**
     * Menampilkan semua jadwal + FILTER SEARCH
     */
    public function cetak(){
    $jadwals = JadwalPart::with([
        'jemaat',
        'pelayanFirman',
        'pendamping'
    ])
    ->orderBy('tanggal')
    ->get();

    $pdf = Pdf::loadView('jadwal.pdf',compact('jadwals'));

    return $pdf->stream('jadwal.pdf');
}

    public function index(Request $request)
    {
        $query = JadwalPart::with([
            'jemaat',
            'pelayanFirman',
            'pendamping'
        ]);

        // 🔍 FILTER TANGGAL
        if ($request->tanggal) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // 🔍 FILTER JEMAAT
        if ($request->jemaat) {
            $query->whereHas('jemaat', function ($q) use ($request) {
                $q->where('nama_jemaat', 'like', '%' . $request->jemaat . '%');
            });
        }

        // 🔍 FILTER PELAYAN
        if ($request->pelayan) {
            $query->whereHas('pelayanFirman', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->pelayan . '%');
            });
        }

        $jadwals = $query->latest()->get();

        return view('jadwal.index', compact('jadwals'));
    }

    /**
     * Form tambah jadwal
     */
    public function create()
    {
        $jemaats = Jemaat::all();
        $pelayanFirmans = PelayanFirman::all();
        $pendampings = Pendamping::all();

        return view('jadwal.create', compact(
            'jemaats',
            'pelayanFirmans',
            'pendampings'
        ));
    }

    /**
     * Simpan jadwal
     */
    public function store(Request $request)
    {
        $request->validate([
            'jemaat_id' => 'required',
            'pelayan_firman_id' => 'required',
            'pendamping_id' => 'required',
            'tanggal' => 'required|date',
        ]);

        $hariInIndonesia = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];

        $namaHariEng = Carbon::parse($request->tanggal)->format('l');
        $hariOtomatis = $hariInIndonesia[$namaHariEng];

        JadwalPart::create([
            'jemaat_id' => $request->jemaat_id,
            'pelayan_firman_id' => $request->pelayan_firman_id,
            'pendamping_id' => $request->pendamping_id,
            'tanggal' => $request->tanggal,
            'hari' => $hariOtomatis,
            'status' => 'terjadwal'
        ]);

        return redirect()
            ->route('jadwal-part.index')
            ->with('success', 'Jadwal berhasil ditambahkan');
    }

    /**
     * Edit
     */
    public function edit(JadwalPart $jadwalPart)
    {
        $jemaats = Jemaat::all();
        $pelayanFirmans = PelayanFirman::all();
        $pendampings = Pendamping::all();

        return view('jadwal.edit', compact(
            'jadwalPart',
            'jemaats',
            'pelayanFirmans',
            'pendampings'
        ));
    }

    /**
     * Update
     */
    public function update(Request $request, JadwalPart $jadwalPart)
    {
        $request->validate([
            'jemaat_id' => 'required',
            'pelayan_firman_id' => 'required',
            'pendamping_id' => 'required',
            'tanggal' => 'required|date',
            'status' => 'required'
        ]);

        $hariInIndonesia = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];

        $namaHariEng = Carbon::parse($request->tanggal)->format('l');
        $hariOtomatis = $hariInIndonesia[$namaHariEng];

        $jadwalPart->update([
            'jemaat_id' => $request->jemaat_id,
            'pelayan_firman_id' => $request->pelayan_firman_id,
            'pendamping_id' => $request->pendamping_id,
            'tanggal' => $request->tanggal,
            'hari' => $hariOtomatis,
            'status' => $request->status
        ]);

        return redirect()
            ->route('jadwal-part.index')
            ->with('success', 'Jadwal berhasil diperbarui');
    }

    public function destroy(JadwalPart $jadwalPart)
    {
        $jadwalPart->delete();

        return redirect()
            ->route('jadwal-part.index')
            ->with('success', 'Jadwal berhasil dihapus');
    }
}