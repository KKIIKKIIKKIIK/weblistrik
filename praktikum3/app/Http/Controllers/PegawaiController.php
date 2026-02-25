<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PegawaiController extends Controller
{
    // Menampilkan data pegawai
    public function index()
    {
        $pegawai = DB::table('tbpegawai')->get();
        return view('pegawai', ['pegawai' => $pegawai]);
    }

    // Menampilkan form tambah pegawai
    public function tambah()
    {
        return view('tambahpegawai');
    }

    // Menyimpan data pegawai baru
    public function storetambah(Request $request)
    {
        DB::table('tbpegawai')->insert([
            'pegawai_nama'    => $request->nama,
            'pegawai_jabatan' => $request->jabatan,
            'pegawai_umur'    => $request->umur,
            'pegawai_alamat'  => $request->alamat,
        ]);

        return redirect('/pegawai');
    }

    // Menampilkan form edit pegawai
    public function edit($id)
    {
        $pegawai = DB::table('tbpegawai')
            ->where('pegawai_id', $id)
            ->get();

        return view('editpegawai', ['pegawai' => $pegawai]);
    }

    // Menyimpan update data pegawai
    public function storeupdate(Request $request)
    {
        DB::table('tbpegawai')
            ->where('pegawai_id', $request->id)
            ->update([
                'pegawai_nama'    => $request->nama,
                'pegawai_jabatan' => $request->jabatan,
                'pegawai_umur'    => $request->umur,
                'pegawai_alamat'  => $request->alamat,
            ]);

        return redirect('/pegawai');
    }
    public function delete($id)
{
// mengambil data pegawai berdasarkan id yang dipilih
DB::table('tbpegawai')->where('pegawai_id',$id)->delete();
// passing data pegawai yang didapat ke view edit.blade.php
return redirect('/pegawai');
}

}
