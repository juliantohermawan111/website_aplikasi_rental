<?php

namespace App\Controllers;

use App\Models\MobilModel;

class Mobil extends BaseController
{
    protected $MobilModel;

    public function __construct()
    {
        $this->MobilModel = new MobilModel();
    }

    public function index()
    {
        $data['mobil'] = $this->MobilModel->findAll();
        return view('mobil/index', $data);
    }

    public function create()
    {
        return view('mobil/create');
    }

    public function store()
    {
        $rules = [
            'nama'           => 'required|min_length[3]',
            'plat_nomor'     => 'required|is_unique[mobil.plat_nomor]',
            'jumlah_unit'    => 'required|numeric',
            'harga_per_hari' => 'required|numeric',
            'harga_per_bulan'=> 'required|numeric',
            'harga_all'      => 'required|numeric',
            'status'         => 'required'
        ];

        if (!$this->validate($rules)) {
            // Jika GAGAL: Kembali ke form dengan membawa pesan error dan input lama
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_mobil'    => $this->request->getPost('nama'),
            'plat_nomor'    => $this->request->getPost('plat_nomor'),
            'jumlah_unit'   => $this->request->getPost('jumlah_unit'),
            'harga_hari'    => $this->request->getPost('harga_per_hari'),
            'harga_bulan'   => $this->request->getPost('harga_per_bulan'),
            'harga_all'     => $this->request->getPost('harga_all'),
            'status'        => $this->request->getPost('status'),
        ];

        $this->MobilModel->save($data);
        return redirect()->to('mobil/index')->with('success', 'Data mobil berhasil disimpan!');
    }
}