<?php

namespace App\Controllers;

class Coba extends BaseController
{
    public function index()
    {
        echo "Hello World!";
    }

    public function cek_db()
    {
        try {
            $db = \Config\Database::connect();
            echo "Koneksi database berhasil!";
        } catch (\Exception $e) {
            echo "Koneksi database gagal: " . $e->getMessage();
        }
    }
    
}
