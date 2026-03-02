<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KelasController extends Controller
{
public function index(){
$namakelas = "XII RPL1";
$namasiswa = ["asep", "cecep", "andi"];
return view('siswa', ['nama' => $namakelas, 'namasiswa' => $namasiswa]);
}
}
