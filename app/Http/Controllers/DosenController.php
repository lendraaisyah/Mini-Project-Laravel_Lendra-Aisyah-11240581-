<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    // Method index()
    public function index()
    {
        return "Ini halaman utama Dosen dari Controller";
    }

    // Method profil()
    public function profil()
    {
        return "Ini halaman profil Dosen dari Controller";
    }
}