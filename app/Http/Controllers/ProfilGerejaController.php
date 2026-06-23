<?php

namespace App\Http\Controllers;

use App\Models\ProfilGereja;
use Illuminate\Http\Request;

class ProfilGerejaController extends Controller
{
    public function index()
    {
        $profils = ProfilGereja::all();

        return view('profil.index', compact('profils'));
    }

    public function create()
    {
        return view('profil.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_gereja' => 'required',
            'sejarah' => 'required',
            'visi' => 'required',
            'misi' => 'required'
        ]);

        $foto = null;

        if ($request->hasFile('foto_gereja')) {

            $foto = $request->file('foto_gereja')
                            ->store('profil-gereja', 'public');
        }

        ProfilGereja::create([
            'nama_gereja' => $request->nama_gereja,
            'alamat' => $request->alamat,
            'sejarah' => $request->sejarah,
            'visi' => $request->visi,
            'misi' => $request->misi,
            'foto_gereja' => $foto
        ]);

        return redirect()
                ->route('profil-gereja.index')
                ->with('success', 'Profil gereja berhasil ditambahkan');
    }

    public function edit(ProfilGereja $profil_gereja)
    {
        return view('profil.edit', compact('profil_gereja'));
    }

    public function update(Request $request, ProfilGereja $profil_gereja)
    {
        $request->validate([
            'nama_gereja' => 'required',
            'sejarah' => 'required',
            'visi' => 'required',
            'misi' => 'required'
        ]);

        $data = [
            'nama_gereja' => $request->nama_gereja,
            'alamat' => $request->alamat,
            'sejarah' => $request->sejarah,
            'visi' => $request->visi,
            'misi' => $request->misi,
        ];

        if ($request->hasFile('foto_gereja')) {

            $data['foto_gereja'] = $request->file('foto_gereja')
                                           ->store('profil-gereja', 'public');
        }

        $profil_gereja->update($data);

        return redirect()
                ->route('profil-gereja.index')
                ->with('success', 'Profil gereja berhasil diperbarui');
    }

    public function destroy(ProfilGereja $profil_gereja)
    {
        $profil_gereja->delete();

        return redirect()
                ->route('profil-gereja.index')
                ->with('success', 'Profil gereja berhasil dihapus');
    }
}