<?php

namespace App\Controllers;

use App\Models\ModelUser;
use App\Models\ModelAdmin;
use App\Models\ModelParcel;
use App\Models\ModelCheckout;


class Home extends BaseController
{
    public function index(): string
    {
        return view('landingpage');
    }

    public function login_admin(): string
    {
        return view('admin/login');
    }

    public function ceklogin_admin()
    {
        $session = session();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $adminModel = new ModelAdmin(); // Menggunakan ModelAdmin
        $admin = $adminModel->where(['username' => $username, 'password' => $password])->first();

        if ($admin) {
            $session->set([
                'username'    => $admin['username'],
                'nama'        => $admin['nama'],
                'login_admin' => true, // Tandai khusus login admin
            ]);
            return redirect()->to(base_url('admin'));
        } else {
            $session->setFlashdata('pesan', '<div class="alert alert-danger">Login Admin Gagal!</div>');
            return redirect()->to(base_url('login_admin')); 
        }
    }

    public function logout_admin(){
        $session = session();
        $session->destroy();
        return redirect()->to(base_url());
    }

    public function login_user(): string
    {
        return view('login');
    }

    public function ceklogin_user() {
        $session = session();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new ModelUser();
        $user = $userModel->where(['email' => $email, 'password' => $password])->first();

        if ($user) {
            $session->set([
                'user_id'    => $user['user_id'], // TAMBAHKAN INI agar fitur keranjang tidak error
                'email'      => $user['email'],
                'nama'       => $user['nama'],
                'login_user' => true,
            ]);
            
            return redirect()->to(base_url('product')); 
        } else {
            $session->setFlashdata('error', 'Email atau Password salah!');
            return redirect()->to(base_url('login_user'));
        }
    }


    public function register_user(){
    return view('register'); // Pastikan file berada di Views/register.php
    }

public function cekregister_user(){
    $userModel = new ModelUser();

    $data = [
        'nama'     => $this->request->getPost('nama'),
        'email'    => $this->request->getPost('email'),
        'password' => $this->request->getPost('password'), 
    ];

    // Eksekusi Simpan
    $save = $userModel->insert($data);

    // Cek apakah hasil simpan tidak kosong/false
    if ($save !== false) {
        session()->setFlashdata('success', 'Akun berhasil dibuat! Silakan login.');
        return redirect()->to(base_url('login_user'));
    } else {
        session()->setFlashdata('error', 'Terjadi kesalahan saat mendaftar.');
        return redirect()->to(base_url('register_user'))->withInput();
    }
    }

    

    public function logout_user(){
        $session = session();
        $session->destroy();
        return redirect()->to(base_url());
    }

    
}
