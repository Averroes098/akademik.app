<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaporanKehadiranController extends Controller
{
    public function index()
{
    return view('krs.index');
}
}
