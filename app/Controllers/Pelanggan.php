<?php

namespace App\Controllers;

use App\Models\PelangganModel;

class Pelanggan extends BaseController
{
    protected $PelangganModel;

    public function __construct()
    {
        $this->PelangganModel = new PelangganModel();
    }

    public function index()
    {
        $data['pelanggan'] = $this->PelangganModel->findAll();
        return view('pelanggan/index', $data);
    }

    public function create()
    {
        return view('pelanggan/create');
    }

    public function store()
    {
        $rules = [
            'nama'           => 'required|min_length[3]',
            'foto_ktp'       => 'required',
            'alamat'         => 'required',
            'no_telp'        => 'required',
            
        ];

        if (!$this->validate($rules)) {
            // Jika GAGAL: Kembali ke form dengan membawa pesan error dan input lama
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'    => $this->request->getPost('nama'),
            'foto_ktp'    => $this->request->getPost('foto_ktp'),
            'alamat'   => $this->request->getPost('alamat'),
            'no_telp'    => $this->request->getPost('no_telp'),
        ];

        $this->PelangganModel->save($data);
        return redirect()->to('pelanggan/index')->with('success', 'Data Pelanggan berhasil disimpan!');
    }
}