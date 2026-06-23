<?php

namespace App\Http\Controllers;

use App\Models\Bpmj;
use Illuminate\Http\Request;

class BpmjController extends Controller
{
    public function index()
    {
        $bpmjs = Bpmj::all();

        return view('bpmj.index', compact('bpmjs'));
    }

    public function create()
    {
        return view('bpmj.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required'
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {

            $foto = $request->file('foto')
                            ->store('bpmj', 'public');
        }

        Bpmj::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'periode' => $request->periode,
            'foto' => $foto
        ]);

        return redirect()
                ->route('bpmj.index')
                ->with('success', 'Data BPMJ berhasil ditambahkan');
    }

    public function edit(Bpmj $bpmj)
    {
        return view('bpmj.edit', compact('bpmj'));
    }

    public function update(Request $request, Bpmj $bpmj)
    {
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required'
        ]);

        $data = [
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'periode' => $request->periode,
        ];

        if ($request->hasFile('foto')) {

            $data['foto'] = $request->file('foto')
                                    ->store('bpmj', 'public');
        }

        $bpmj->update($data);

        return redirect()
                ->route('bpmj.index')
                ->with('success', 'Data BPMJ berhasil diperbarui');
    }

    public function destroy(Bpmj $bpmj)
    {
        $bpmj->delete();

        return redirect()
                ->route('bpmj.index')
                ->with('success', 'Data BPMJ berhasil dihapus');
    }
}