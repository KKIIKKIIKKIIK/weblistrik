<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PembelianCon extends Controller
{
    public function storeinput(Request $request)
    {
        // hitung jumlah data di tabel pembelians
        $data = DB::table('pembelians')->count();
        $result = $data + 1;

        // insert data ke tabel pembelians
        DB::table('pembelians')->insert([
            'kode_pembelian' => "P-" . $request->kodeproduk . "-" . Auth::user()->id . $result,
            'produk_id'      => $request->kodeproduk,
            'banyak'         => $request->banyak,
            'bayar'          => $request->harga * $request->banyak,
            'user_id'        => Auth::user()->id,
            'status'         => 'Verifikasi',
        ]);

        // alihkan halaman ke route pembelian
        return redirect('/admin/pembelians');
    }
}
