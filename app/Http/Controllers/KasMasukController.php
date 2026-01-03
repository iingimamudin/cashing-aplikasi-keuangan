<?php

namespace App\Http\Controllers;

use App\Models\KasMasuk;
use Illuminate\Http\Request;

class KasMasukController extends Controller
{
    public function index()
    {
        $data = KasMasuk::latest()->get();
        return view('kas_masuk.index', compact('data'));
    }

    public function create()
    {
        return view('kas_masuk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'=>'required',
            'keterangan'=>'required',
            'jumlah'=>'required|numeric'
        ]);

        KasMasuk::create([
            'tanggal'=>$request->tanggal,
            'keterangan'=>$request->keterangan,
            'jumlah'=>$request->jumlah,
            'user_id'=>auth()->id()
        ]);

        return redirect()->route('kas-masuk.index')->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = KasMasuk::findOrFail($id);
        return view('kas_masuk.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal'=>'required',
            'keterangan'=>'required',
            'jumlah'=>'required|numeric'
        ]);

        $item = KasMasuk::findOrFail($id);
        $item->update([
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'jumlah' => $request->jumlah,
        ]);

        return redirect()->route('kas-masuk.index')->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        KasMasuk::findOrFail($id)->delete();
        return back()->with('success','Data berhasil dihapus');
    }
}
