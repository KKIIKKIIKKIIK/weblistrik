<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PembelianCon extends Controller
{
    public function storeinput(Request $request)
    {
        // ─────────────────────────────────────────────────────────────────
        // Deteksi apakah input dari KERANJANG (array) atau BELI LANGSUNG (single)
        // ─────────────────────────────────────────────────────────────────
        $isCart = is_array($request->kodeproduk);

        if ($isCart) {
            // ═══════════════════════════════════════
            // PEMBELIAN DARI KERANJANG (multi-item)
            // ═══════════════════════════════════════
            $kodeprodukArr = $request->kodeproduk;
            $hargaArr      = $request->harga;
            $banyakArr     = $request->banyak;

            // Validasi semua item
            foreach ($kodeprodukArr as $i => $kodeproduk) {
                $banyak = (int) $banyakArr[$i];
                $produk = DB::table('produks')->where('id', $kodeproduk)->first();

                if (!$produk) {
                    return redirect()->back()->with('error', "Produk tidak ditemukan.");
                }
                if ($banyak < 1) {
                    return redirect()->back()->with('error', "Jumlah pembelian minimal 1 unit.");
                }
                if ($banyak > $produk->stok) {
                    return redirect()->back()->with('error', "Stok produk '{$produk->tipe}' tidak mencukupi. Tersedia: {$produk->stok} unit.");
                }
            }

            // Proses semua item
            DB::transaction(function () use ($kodeprodukArr, $hargaArr, $banyakArr) {
                foreach ($kodeprodukArr as $i => $kodeproduk) {
                    $kodeproduk = (int) $kodeproduk;
                    $harga      = (int) $hargaArr[$i];
                    $banyak     = (int) $banyakArr[$i];
                    $bayar      = $harga * $banyak;

                    // Hitung nomor urut pembelian
                    $data   = DB::table('pembelians')->count();
                    $result = $data + 1;

                    // Insert data ke table tbpembelian
                    DB::table('pembelians')->insert([
                        'kode_pembelian' => 'P-' . $kodeproduk . '-' . Auth::user()->id . $result,
                        'produk_id'      => $kodeproduk,
                        'banyak'         => $banyak,
                        'bayar'          => $bayar,
                        'user_id'        => Auth::user()->id,
                        'status'         => 'Verifikasi',
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);

                    // Kurangi stok produk
                    DB::table('produks')
                        ->where('id', $kodeproduk)
                        ->decrement('stok', $banyak);
                }
            });

            return redirect('/admin/pembelians')->with('success', 'Pembelian berhasil! Semua item sedang diproses.');

        } else {
            // ═══════════════════════════════════════
            // PEMBELIAN LANGSUNG (single item)
            // — logika SAMA PERSIS dengan kode asli —
            // ═══════════════════════════════════════
            $kodeproduk = (int) $request->kodeproduk;
            $harga      = (int) $request->harga;
            $banyak     = (int) $request->banyak;
            $bayar      = $harga * $banyak;

            // Validasi stok
            $produk = DB::table('produks')->where('id', $kodeproduk)->first();
            if (!$produk) {
                return redirect()->back()->with('error', 'Produk tidak ditemukan.');
            }
            if ($banyak < 1) {
                return redirect()->back()->with('error', 'Jumlah pembelian minimal 1 unit.');
            }
            if ($banyak > $produk->stok) {
                return redirect()->back()->with('error', "Stok tidak mencukupi. Tersedia: {$produk->stok} unit.");
            }

            // insert data ke table tbpembelian
            $data   = DB::table('pembelians')->count();
            $result = $data + 1;

            DB::table('pembelians')->insert([
                'kode_pembelian' => 'P-' . $kodeproduk . '-' . Auth::user()->id . $result,
                'produk_id'      => $kodeproduk,
                'banyak'         => $banyak,
                'bayar'          => $bayar,
                'user_id'        => Auth::user()->id,
                'status'         => 'Verifikasi',
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            // kurangi stok produk
            DB::table('produks')
                ->where('id', $kodeproduk)
                ->decrement('stok', $banyak);

            return redirect('/admin/pembelians')->with('success', 'Pembelian berhasil!');
        }
    }
}
