<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class GajiController extends Controller
{
           public function index()
    {
        $gaji = DB::table('tbgaji')->get();
        return view('gaji', ['gaji' => $gaji]);
    }
}
