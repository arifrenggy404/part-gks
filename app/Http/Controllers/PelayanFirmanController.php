<?php

namespace App\Http\Controllers;

use App\Models\PelayanFirman;
use Illuminate\Http\Request;

class PelayanFirmanController extends Controller
{
    /**
     * Menampilkan semua data pelayan firman dengan fitur pencarian dan pagination
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pelayanFirmans = PelayanFirman::query()
            ->when($search, function ($query, $search) {
                return $query->where('nama', 'like', "%{$search}%")
                             ->orWhere('no_hp', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10); // Membagi data 10 baris per halaman

        return view('pelayan.index', compact('pelayanFirmans'));
    }

    /**
     * Menampilkan form tambah
     */
    public function create()
    {
        return view('pelayan.create');
    }

    /**
     * Menyimpan data
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required'
        ]);

        PelayanFirman::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp
        ]);

        return redirect()
            ->route('pelayan-firman.index')
            ->with('success', 'Data pelayan firman berhasil ditambahkan');
    }

    /**
     * Form edit
     */
    public function edit(PelayanFirman $pelayanFirman)
    {
        return view('pelayan.edit', compact('pelayanFirman'));
    }

    /**
     * Update data
     */
    public function update(Request $request, PelayanFirman $pelayanFirman)
    {
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required'
        ]);

        $pelayanFirman->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp
        ]);

        return redirect()
                ->route('pelayan-firman.index')
                ->with('success', 'Data pelayan firman berhasil diperbarui');
    }

    /**
     * Hapus data
     */
    public function destroy(PelayanFirman $pelayanFirman)
    {
        $pelayanFirman->delete();

        return redirect()
                ->route('pelayan-firman.index')
                ->with('success', 'Data pelayan firman berhasil dihapus');
    }
}