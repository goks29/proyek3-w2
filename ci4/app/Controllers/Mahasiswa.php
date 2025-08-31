<?php

namespace App\Controllers;

class Mahasiswa extends BaseController
{
    public function index()
    {
        // koneksi via CI4
        $db = \Config\Database::connect();

        //query
        $result = $db->query("SELECT nim, nama, umur FROM mahasiswa ORDER BY nim ASC")->getResultArray();
        
        // kirim ke view
        return view('display_mahasiswa', ['mahasiswa' => $result]);
    }

    public function detail($nim)
    {
        // koneksi via CI4
        $db = \Config\Database::connect();

        //query
        $result = $db->query("SELECT * FROM mahasiswa WHERE nim = ?", [$nim])->getRowArray();
        
        // kirim ke view
        return view('display_mahasiswa', ['mahasiswa' => $result]);
    }
    
    //buat data
    public function create()
    {
        return view('create_mahasiswa');
    }

    //simpan data
    public function store() 
    {
        $db = \Config\Database::connect();
        $db->query("INSERT INTO mahasiswa (nim, nama, umur) VALUES (?, ?, ?)", [ $this->request->getPost('nim'), $this->request->getPost('nama'), $this->request->getPost('umur') ]);
        return redirect()->to('/Mahasiswa');
    }

    // edit data
    public function edit($nim) {
        $db = \Config\Database::connect();
        $result = $db->query("SELECT * FROM mahasiswa WHERE nim = ?", [$nim])->getRowArray();

        return view('edit_mahasiswa', ['mahasiswa' => $result]);
    }

    // update
     public function update($nim)
    {
        $db = \Config\Database::connect();
        $db->query("UPDATE mahasiswa SET nama = ?, umur = ? WHERE nim = ?", [ $this->request->getPost('nama'), $this->request->getPost('umur'), $nim]);

        return redirect()->to('/Mahasiswa');
    }

    // Hapus data
    public function delete($nim)
    {
        $db = \Config\Database::connect();
        $db->query("DELETE FROM mahasiswa WHERE nim = ?", [$nim]);

        return redirect()->to('/Mahasiswa');
    }


    //cari data
    public function search()
    {
        $keyword = $this->request->getGet('keyword');
        $db = \Config\Database::connect();

        $result = $db->query("SELECT nim, nama, umur FROM mahasiswa WHERE nim LIKE ? OR nama LIKE ?", [ "%$keyword%", "%$keyword%"])->getResultArray();

        return view('display_mahasiswa', ['mahasiswa' => $result]);
    }
}

