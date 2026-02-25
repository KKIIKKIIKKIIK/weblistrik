<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MapelController extends Controller
{
public function index(){
$namamapel = "matematika";
$namapamong = ["ki sunarto", "ki surahman", "ki fatahillah", "nyi dwinta", "nyi anita"];
return view('mapel', ['namamapel' => $namamapel, 'namapamong' => $namapamong]);
}
}



