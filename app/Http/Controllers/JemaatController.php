<?php

namespace App\Http\Controllers;

use App\Models\Jemaat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class JemaatController extends Controller
{
    /**
     * Menampilkan semua data jemaat dengan fitur pencarian (Nama, Wilayah, NIK)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $jemaats = Jemaat::query()
            ->when($search, function ($query, $search) {
                return $query->where('nik', 'like', "%{$search}%")
                             ->orWhere('nama_jemaat', 'like', "%{$search}%")
                             ->orWhere('wilayah', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('jemaat.index', compact('jemaats'));
    }

    /**
     * Menampilkan form tambah jemaat
     */
    public function create()
    {
        return view('jemaat.create');
    }

    /**
     * Menyimpan data jemaat baru ke database
     */
    public function store(Request $request)
    {
        // Validasi yang sudah diperbarui dengan aturan numeric
        $request->validate([
            'nama_jemaat' => 'required',  
            'nik'         => 'required|numeric|digits:16|unique:jemaats,nik', 
            'alamat'      => 'required',
            'wilayah'     => 'required',
        ]);

        Jemaat::create([
            'nik'         => $request->nik,
            'nama_jemaat' => $request->nama_jemaat,
            'alamat'      => $request->alamat,
            'wilayah'     => $request->wilayah
        ]);

        return redirect()
            ->route('jemaat.index')
            ->with('success', 'Data jemaat berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail jemaat
     */
    public function show(Jemaat $jemaat)
    {
        return view('jemaat.show', compact('jemaat'));
    }

    /**
     * Menampilkan form edit
     */
    public function edit(Jemaat $jemaat)
    {
        return view('jemaat.update', compact('jemaat'));
    }

    /**
     * Update data jemaat di database
     */
    public function update(Request $request, Jemaat $jemaat)
    {
        // Validasi pada update disesuaikan juga agar mendukung pengecekan tipe numeric
        $request->validate([
            'nama_jemaat' => 'required',  
            'nik'         => 'required|numeric|digits:16|unique:jemaats,nik,' . $jemaat->id, 
            'alamat'      => 'required',
            'wilayah'     => 'required',
        ]);

        $jemaat->update([
            'nik'         => $request->nik,
            'nama_jemaat' => $request->nama_jemaat,
            'alamat'      => $request->alamat,
            'wilayah'     => $request->wilayah
        ]);

        return redirect()
            ->route('jemaat.index')
            ->with('success', 'Data jemaat berhasil diperbarui.');
    }

    /**
     * Hapus data jemaat
     */
    public function destroy(Jemaat $jemaat)
    {
        $jemaat->delete();

        return redirect()
            ->route('jemaat.index')
            ->with('success', 'Data jemaat berhasil dihapus.');
    }

public function cetak()
{
    $jemaats = Jemaat::orderBy('nama_jemaat')->get();

    $pdf = Pdf::loadView('jemaat.pdf', compact('jemaats'));

    return $pdf->stream('data-jemaat.pdf');
}
}