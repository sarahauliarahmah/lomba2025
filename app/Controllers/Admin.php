<?php

namespace App\Controllers;

use App\Models\ModelParcel;
use App\Models\ModelCheckout;
use App\Models\ModelUser;

class Admin extends BaseController
{
    public function index()
    {
        $session = session();
        if($session->get('username') != '' && $session->get('login_admin')==true){
            return view('admin/layout/v_content');
        } else {
            return redirect()->to(base_url());
        }
    }

//////////////////////////////////////////////PARCEL///////////////////////////////////////////////////////////

    public function dataparcel(){
        $session = session();
        if($session->get('username') != '' && $session->get('login_admin')==true){
            $parcelModel = new ModelParcel();
            $data = [
                'title' => 'Data Parcel',
                'parcel' => $parcelModel->findAll()
            ];
            return view('admin/v_dataparcel', $data);
        } else {
            return redirect()->to(base_url());
        }
    }

    public function simpanparcel(){
    $session = session();

    // Proteksi login admin
    if ($session->get('username') != '' && $session->get('login_admin') == true) {
        $parcelModel = new ModelParcel(); 
        
        // Mengambil file foto
        $foto = $this->request->getFile('foto');
        $namaFoto = '';

        // Validasi dan pemindahan file
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
        $namaFoto = $foto->getRandomName();
        // PERBAIKAN: Pindahkan ke admin_assets agar sesuai dengan template
        $foto->move('admin_assets/img/parcel/', $namaFoto);
        }

        // Menyiapkan data untuk insert
        $insert = [
            'parcel_id'   => $this->request->getVar('parcel_id'),
            'nama_parcel' => $this->request->getVar('nama_parcel'),
            'stock'       => $this->request->getVar('stock'),
            'harga'       => $this->request->getVar('harga'),
            'foto'        => $namaFoto, // Simpan nama filenya saja
        ];

        // Eksekusi insert ke tabel
        $parcelModel->insert($insert);

        // Notifikasi sukses
        $session->setFlashdata('pesan', '
            <div class="alert alert-success">
                <span><b> Sukses - </b> Data parcel berhasil disimpan!</span>
            </div>');

        return redirect()->to(base_url('admin/dataparcel'));
    } else {
        return redirect()->to(base_url('login_admin'));
    }
}

    public function inputparcel() {
    $session = session();
    if ($session->get('username') != '' && $session->get('login_admin') == true) {
        $parcelModel = new ModelParcel();
        $data['parcel'] = $parcelModel->findAll();
        
        // PERBAIKAN: Tambahkan path folder 'admin/'
        return view('admin/v_parcel', $data); 
    } else {
        return redirect()->to(base_url('login_admin'));
    }
}

    public function hapusparcel($parcel_id = ''){
    $session = session();
    if ($session->get('username') != '' && $session->get('login_admin') == true) {
        $parcelModel = new ModelParcel();
        $parcel = $parcelModel->where('parcel_id', $parcel_id)->first();
        $data = [
            'p'=> $parcel,
        ];
        return view('admin/v_hapusparcel', $data);
    } else {
        return redirect()->to(base_url());
    }
}

    public function deleteparcel()
{
    $session = session();
    
    // PERBAIKAN: Ubah 'login' menjadi 'login_admin' agar sesuai dengan session saat login
    if ($session->get('username') != '' && $session->get('login_admin') == true) {
        
        $parcelModel = new ModelParcel();
        
        // Ambil ID dari input form (pastikan di view hapus ada <input type="hidden" name="parcel_id">)
        $parcel_id = $this->request->getVar('parcel_id'); 
        
        if ($parcel_id) {
            // CodeIgniter 4 model delete cukup menerima ID sebagai parameter
            $parcelModel->delete($parcel_id);

            $session->setFlashdata('pesan',
                '<div class="alert alert-warning alert-with-icon" data-notify="container">
                    <button type="button" aria-hidden="true" class="close">×</button>
                    <span data-notify="icon" class="pe-7s-check"></span>
                    <span data-notify="message"> Data parcel Berhasil Dihapus</span>
                </div>');
        }

        return redirect()->to(base_url('admin/dataparcel'));
    } else {
        // Jika session tidak valid, arahkan ke halaman login
        return redirect()->to(base_url('login_admin'));
    }
}

    public function editparcel($parcel_id)
    {
        $parcelModel = new ModelParcel();
        $parcel = $parcelModel->where('parcel_id', $parcel_id)->first();
        // $sales = $salesModel ->findAll();

        $data = [
            'p' => $parcel,
        ];

       return view('admin/v_editparcel', $data);
    }

    public function updateparcel(){
    $session = session();
    if ($session->get('username') != '' && $session->get('login_admin') == true) {
        $parcelModel = new ModelParcel();

        $parcel_id = $this->request->getVar('parcel_id');

        $foto = $this->request->getFile('foto');
        $namaFoto = '';

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $foto->move('admin_assets/img/parcel/', $namaFoto);
        } else {
            $namaFoto = $this->request->getVar('old_foto');
        }

        // Data yang akan di-update (tanpa mengubah parcel_id)
        $update = [
            'nama_parcel' => $this->request->getVar('nama_parcel'),
            'stock' => $this->request->getVar('stock'),
            'harga' => $this->request->getVar('harga'),
            'foto' => $namaFoto,
        ];

        $parcelModel->update($parcel_id, $update);

        $session->setFlashdata('pesan',
        '<div class="alert alert-info alert-with-icon" data-notify="container">
            <button type="button" aria-hidden="true" class="close">×</button>
            <span data-notify="icon" class="pe-7s-check"></span>
            <span data-notify="message"> Data parcel berhasil diupdate</span>
        </div>');

        return redirect()->to(base_url() . 'admin/dataparcel');
    } else {
        return redirect()->to(base_url());
    }
}
//////////////////////////////////////////////END parcel///////////////////////////////////////////////////////////////////////////


//////////////////////////////////////////////PESANAN///////////////////////////////////////////////////////////

    public function datapesanan()
    {
        $session = session();
        if ($session->get('username') != '' && $session->get('login_admin') == true) {
            $checkoutModel = new ModelCheckout();
            
            // Ambil semua data dari tabel checkout untuk ditampilkan di v_pesanan.php
            $data = [
                'title'   => 'Data Pesanan Client',
                'pesanan' => $checkoutModel->orderBy('tanggal_pesan', 'DESC')->findAll()
            ];

            return view('admin/v_pesanan', $data);
        } else {
            return redirect()->to(base_url('login_admin'));
        }
    }

    public function update_status($checkout_id)
    {
        $session = session();
        if ($session->get('username') != '' && $session->get('login_admin') == true) {
            $checkoutModel = new ModelCheckout();
            
            // Ambil status baru dari form dropdown di view
            $status_baru = $this->request->getPost('status');

            $checkoutModel->update($checkout_id, [
                'status' => $status_baru
            ]);

            $session->setFlashdata('pesan', '
                <div class="alert alert-success">
                    <span><b> Berhasil - </b> Status pesanan telah diperbarui menjadi ' . $status_baru . '</span>
                </div>');

            return redirect()->to(base_url('admin/datapesanan'));
        } else {
            return redirect()->to(base_url('login_admin'));
        }
    }

    

    public function cetak_tanda_terima($id)
    {
        $checkoutModel = new \App\Models\ModelCheckout();
        $data['p'] = $checkoutModel->find($id);
        
        // Kita gunakan library QR Code eksternal atau Google Chart API untuk QR Link Gmaps
        $data['qr_url'] = "https://chart.googleapis.com/chart?chs=150x150&cht=qr&chl=" . urlencode($data['p']['gmap_link']);
        
        return view('admin/v_cetak_tanda_terima', $data);
    }

    //////////////////////////////////////////////END PESANAN///////////////////////////////////////////////////////////

//////////////////////////////////////////////USER///////////////////////////////////////////////////////////
    // Menampilkan Tabel Utama
public function datauser() {
    $userModel = new \App\Models\ModelUser();
    return view('admin/v_user', ['users' => $userModel->findAll()]);
}

// Menampilkan Form Tambah
public function inputuser() {
    return view('admin/v_datauser');
}

// Menampilkan Form Edit
public function edituser_view($id) {
    $userModel = new \App\Models\ModelUser();
    return view('admin/v_editdatauser', ['user' => $userModel->find($id)]);
}

// Menampilkan Halaman Hapus
public function hapususer_view($id) {
    $userModel = new \App\Models\ModelUser();
    return view('admin/v_hapusdatauser', ['user' => $userModel->find($id)]);
}

//////////////////////////////////////////////END USER///////////////////////////////////////////////////////////
}

