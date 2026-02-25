<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class LemburController extends Controller
{
           public function index()
    {
        $lembur = DB::table('tblembur')->get();
        return view('lembur', ['lembur' => $lembur]);
    }
}
