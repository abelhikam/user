<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProgramController extends Controller
{
public function penunjangan() {
    return view('user.penunjangan');
}

public function penataan() {
    return view('user.penataan');
}

public function kerjasama() {
    return view('user.kerjasama');
}

public function administrasi() {
    return view('user.administrasi');
}

public function pemberdayaan() {
    return view('user.pemberdayaan');
}

}
