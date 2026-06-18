<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Lat1Controller extends Controller
{
    // Fungsi untuk Latihan 1
    public function index() {
        $data["nama"] = "Farhan";
        $data["asal"] = "Purwokerto";
        return view('v_latihan1', $data);
    }

    // Fungsi untuk Latihan 2
    public function method2() {
        $data['title'] = "Daftar Mahasiswa";
        $data['daf_mhs'] = array(
            array("nama" => "Farhan", "asal" => "Purwokerto"),
            array("nama" => "Budi", "asal" => "Jakarta"),
            array("nama" => "Roni", "asal" => "Surabaya")
        );
        return view('v_latihan2', $data);
    }
}