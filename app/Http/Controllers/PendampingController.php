<?php

namespace App\Http\Controllers;

use App\Models\Pendamping;
use Illuminate\Http\Request;

class PendampingController extends Controller
{
    /**
     * Tampilkan semua data pendamping dengan fitur pencarian dan pagination
     */
    public function index(Request $request)
    {
        // Mengambil kata kunci pencarian
        $search = $request->input('search');

        // Query data berdasarkan pencarian dan urutan terbaru dengan pagination
        $pendampings = Pendamping::query()
            ->when($search, function ($query, $search) {
                return $query->where('nama', 'like', "%{$search}%")
                             ->orWhere('no_hp', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10); // Menampilkan 10 data per halaman

        return view('pendamping.index', compact('pendampings'));
    }

    /**
     * Form tambah pendamping
     */
    public function create()
    {
        return view('pendamping.create');
    }

    /**
     * Simpan data pendamping
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required'
        ]);

        Pendamping::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp
        ]);

        return redirect()
                ->route('pendamping.index')
                ->with('success', 'Data pendamping berhasil ditambahkan');
    }

    /**
     * Form edit pendamping
     */
    public function edit(Pendamping $pendamping)
    {
        return view('pendamping.edit', compact('pendamping'));
    }

    /**
     * Update data pendamping
     */
    public function update(Request $request, Pendamping $pendamping)
    {
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required'
        ]);

        $pendamping->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp
        ]);

        return redirect()
                ->route('pendamping.index')
                ->with('success', 'Data pendamping berhasil diperbarui');
    }

    /**
     * Hapus data pendamping
     */
    public function destroy(Pendamping $pendamping)
    {
        $pendamping->delete();

        return redirect()
                ->route('pendamping.index')
                ->with('success', 'Data pendamping berhasil dihapus');
    }
}