<?php

namespace App\Http\Controllers;

use App\Models\KasKeluar;
use Illuminate\Http\Request;

class KasKeluarController extends Controller
{
    public function index()
    {
        $data = KasKeluar::latest()->get();
        return view('kas_keluar.index', compact('data'));
    }

    public function create()
    {
        return view('kas_keluar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'=>'required',
            'keterangan'=>'required',
            'jumlah'=>'required|numeric'
        ]);

        KasKeluar::create([
            'tanggal'=>$request->tanggal,
            'keterangan'=>$request->keterangan,
            'jumlah'=>$request->jumlah,
            'user_id'=>auth()->id()
        ]);

        return redirect()->route('kas-keluar.index')->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = KasKeluar::findOrFail($id);
        return view('kas_keluar.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal'=>'required',
            'keterangan'=>'required',
            'jumlah'=>'required|numeric'
        ]);

        $item = KasKeluar::findOrFail($id);
        $item->update([
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'jumlah' => $request->jumlah,
        ]);

        return redirect()->route('kas-keluar.index')->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        KasKeluar::findOrFail($id)->delete();
        return back()->with('success','Data berhasil dihapus');
    }
}
