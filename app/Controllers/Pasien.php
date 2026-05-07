<?php

namespace App\Controllers;

class Pasien extends BaseController
{
    // tampil data
    public function index()
    {
        $db = \Config\Database::connect();

        $data['pasien'] = $db->table('pasien')->get()->getResultArray();

        return view('pasien/index', $data);
    }

    // form tambah
    public function tambah()
    {
        return view('pasien/tambah');
    }

    // simpan data
    public function simpan()
    {
        $db = \Config\Database::connect();

        $db->table('pasien')->insert([
            'nama'   => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp'  => $this->request->getPost('no_hp')
        ]);

        return redirect()->to('/pasien');
    }

    // form edit
    public function edit($id)
    {
        $db = \Config\Database::connect();

        $pasien = $db->table('pasien')
            ->getWhere(['id' => $id])
            ->getRowArray();

        return view('pasien/edit', ['pasien' => $pasien]);
    }

    // update data
    public function update($id)
    {
        $db = \Config\Database::connect();

        $db->table('pasien')->update([
            'nama'   => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp'  => $this->request->getPost('no_hp')
        ], ['id' => $id]);

        return redirect()->to('/pasien');
    }

    // hapus data
    public function hapus($id)
    {
        $db = \Config\Database::connect();

        $db->table('pasien')->delete(['id' => $id]);

        return redirect()->to('/pasien');
    }
}