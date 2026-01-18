<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;

class KegiatanController extends Controller
{
    // menampilkan daftar kegiatan
    public function index()
    {
        $kegiatan = Kegiatan::latest()->get();
        return view('kegiatan.index', compact('kegiatan'));
    }

    // menampilkan form tambah kegiatan
    public function create()
    {
        return view('kegiatan.create');
    }

    // menyimpan data kegiatan
    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required',
            'lokasi'    => 'required',
            'tanggal'   => 'required',
            'deskripsi' => 'required',
            'foto'      => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // upload foto
        $foto = $request->file('foto')->store('kegiatan', 'public');

        // simpan ke database
        Kegiatan::create([
            'nama'      => $request->nama,
            'lokasi'    => $request->lokasi,
            'tanggal'   => $request->tanggal,
            'deskripsi' => $request->deskripsi,
            'foto'      => $foto
        ]);

        return redirect('/kegiatan')->with('success', 'Kegiatan berhasil ditambahkan');
    }
}
