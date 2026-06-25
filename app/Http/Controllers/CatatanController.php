<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Catatan;

class CatatanController extends Controller
{
    public function index()
    {
        $catatan = Catatan::all();
        return view('catatan.index', compact('catatan'));
    }

    public function create()
    {
        return view('catatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required|min:10',
            'tanggal' => 'required|date',
            'kategori' => 'required'
        ]);

        Catatan::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal' => $request->tanggal,
            'kategori' => $request->kategori
        ]);

        return redirect('/catatan');
    }

    public function edit($id)
    {
        $catatan = Catatan::find($id);
        return view('catatan.edit', compact('catatan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required|min:10',
            'tanggal' => 'required|date',
            'kategori' => 'required'
        ]);

        $catatan = Catatan::find($id);
        
        $catatan->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal' => $request->tanggal,
            'kategori' => $request->kategori
        ]);

        return redirect('/catatan');
    }

    public function destroy($id)
    {
        Catatan::find($id)->delete();
        return redirect('/catatan');
    }
}