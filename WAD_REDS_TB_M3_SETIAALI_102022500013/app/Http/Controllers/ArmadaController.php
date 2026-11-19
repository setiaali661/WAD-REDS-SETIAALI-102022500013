<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ArmadaModel;

class ArmadaController extends Controller
{
    // Menampilkan data armada
    public function index()
    {
        $armada = ArmadaModel::all();

        return view('armada.index', compact('armada'));
    }

    // Form tambah
    public function create()
    {
        return view('armada.create');
    }

    // Menyimpan data
    public function store(Request $request)
    {
        $request->validate([
            'plat' => 'required|max:15',
            'merk' => 'required|max:100',
            'tahun' => 'required|integer|min:1901|max:2155',
            'status' => 'required|in:Tersedia,Disewa'
        ]);

        ArmadaModel::create($request->only([
            'plat',
            'merk',
            'tahun',
            'status'
        ]));

        return redirect()->route('armada.index')
            ->with('success', 'Data armada berhasil ditambahkan!');
    }

    // Form edit
    public function edit($id)
    {
        $armada = ArmadaModel::findOrFail($id);

        return view('armada.edit', compact('armada'));
    }

    // Memperbarui data
    public function update(Request $request, $id)
    {
        $request->validate([
            'plat' => 'required|max:15',
            'merk' => 'required|max:100',
            'tahun' => 'required|integer|min:1901|max:2155',
            'status' => 'required|in:Tersedia,Disewa'
        ]);

        $armada = ArmadaModel::findOrFail($id);

        $armada->update($request->only([
            'plat',
            'merk',
            'tahun',
            'status'
        ]));

        return redirect()->route('armada.index')
            ->with('success', 'Data armada berhasil diperbarui!');
    }

    // Menghapus data
    public function destroy($id)
    {
        $armada = ArmadaModel::findOrFail($id);

        $armada->delete();

        return redirect()->route('armada.index')
            ->with('success', 'Data armada berhasil dihapus!');
    }
}