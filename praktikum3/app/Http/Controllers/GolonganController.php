<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GolonganController extends Controller
{
    // Menampilkan data golongan
    public function index()
    {
        $golongan = DB::table('tb_golongan')->get();
        return view('golongan', ['golongan' => $golongan]);
    }

    // Form tambah golongan
    public function tambah()
    {
        return view('tambahgolongan');
    }

    // Simpan data golongan
    public function storetambah(Request $request)
    {
        DB::table('tb_golongan')->insert([
            'golongan_nama'         => $request->golongan_nama,
            'gaji_pokok'            => $request->gaji_pokok,
            'tunjangan_keluarga'    => $request->tunjangan_keluarga,
            'tunjangan_transport'   => $request->tunjangan_transport,
            'tunjangan_makan'       => $request->tunjangan_makan,
        ]);

        return redirect('/golongan');
    }

    // Form edit
    public function edit($id)
    {
        $golongan = DB::table('tb_golongan')
            ->where('golongan_id', $id)
            ->get();

        return view('editgolongan', ['golongan' => $golongan]);
    }

    // Update data
    public function storeupdate(Request $request)
    {
        DB::table('tb_golongan')
            ->where('golongan_id', $request->id)
            ->update([
                'golongan_nama'         => $request->golongan_nama,
                'gaji_pokok'            => $request->gaji_pokok,
                'tunjangan_keluarga'    => $request->tunjangan_keluarga,
                'tunjangan_transport'   => $request->tunjangan_transport,
                'tunjangan_makan'       => $request->tunjangan_makan,
            ]);

        return redirect('/golongan');
    }

    // Hapus data
    public function delete($id)
    {
        DB::table('tb_golongan')->where('golongan_id', $id)->delete();
        return redirect('/golongan');
    }
}
