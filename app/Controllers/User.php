<?php

namespace App\Controllers;
use App\Models\ModelParcel;
use App\Models\ModelUser;
use App\Models\ModelCart;
use App\Models\ModelCheckout;

class User extends BaseController
{
     public function index()
    {
        $session = session();
        if($session->get('email') != '' && $session->get('login_user')==true){
            return view('layout/v_content');
        } else {
            return redirect()->to(base_url());
        }
    }

    public function product()
    {
        $parcelModel = new ModelParcel();
        
        $data = [
            'title'  => 'Daftar Produk Parcel',
            'parcel' => $parcelModel->findAll() // Mengambil semua data yang diinput admin
        ];

        return view('product', $data);
    }

    public function catalog(){
        $session = session();
        if($session->get('email') != '' && $session->get('login_user')==true){
            return view('catalog');
        } else {
            return redirect()->to(base_url());
        }
    }

    public function cart(){
    // Cek apakah user sudah login melalui session
        if (!session()->get('login_user')) {
            return redirect()->to(base_url('login_user'))->with('error', 'Silakan login terlebih dahulu.');
        }

        $cartModel = new ModelCart();
        $user_id = session()->get('user_id'); // Pastikan user_id disimpan saat login

        $data = [
            'title' => 'Keranjang Belanja',
            'cart'  => $cartModel->getCartByUser($user_id),
        ];

        return view('cart', $data);
    }

    public function add_to_cart(){
        if (!session()->get('login_user')) {
            return redirect()->to(base_url('login_user'));
        }

        $cartModel = new ModelCart();
        
        $user_id    = session()->get('user_id');
        $parcel_id  = $this->request->getPost('id');
        $harga      = $this->request->getPost('harga');
        $quantity   = 1; // Default tambah satu

        // Cek apakah item yang sama sudah ada di keranjang user tersebut
        $existing = $cartModel->where(['user_id' => $user_id, 'parcel_id' => $parcel_id])->first();

        if ($existing) {
            // Jika ada, update quantity dan total_harga
            $newQty = $existing['quantity'] + $quantity;
            $cartModel->update($existing['cart_id'], [
                'quantity'    => $newQty,
                'total_harga' => $newQty * $harga
            ]);
        } else {
            // Jika belum ada, buat baris baru di tabel cart
            $cartModel->insert([
                'user_id'     => $user_id,
                'parcel_id'   => $parcel_id,
                'harga'       => $harga,
                'quantity'    => $quantity,
                'total_harga' => $harga * $quantity
            ]);
        }

        return redirect()->to(base_url('user/cart'))->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function update_cart($cart_id, $action){
        $cartModel = new \App\Models\ModelCart();
        $item = $cartModel->find($cart_id);

        if ($item) {
            $newQty = $item['quantity'];

            if ($action == 'plus') {
                $newQty++;
            } elseif ($action == 'minus' && $newQty > 1) {
                $newQty--;
            }

            // Hitung total harga baru berdasarkan quantity baru
            $dataUpdate = [
                'quantity'    => $newQty,
                'total_harga' => $newQty * $item['harga']
            ];

            $cartModel->update($cart_id, $dataUpdate);
        }

        return redirect()->to(base_url('user/cart'));
    }

    public function delete_cart($cart_id){
        if (!session()->get('login_user')) {
            return redirect()->to(base_url('login_user'));
        }

        $cartModel = new \App\Models\ModelCart();
        
        // Pastikan hanya bisa menghapus cart milik sendiri
        $user_id = session()->get('user_id');
        $cartModel->where(['cart_id' => $cart_id, 'user_id' => $user_id])->delete();

        return redirect()->to(base_url('user/cart'))->with('success', 'Item berhasil dihapus.');
    }

    public function checkout() {
        if (!session()->get('login_user')) {
            return redirect()->to(base_url('login_user'));
        }

        $cartModel = new ModelCart();
        $user_id = session()->get('user_id');

        $data = [
            'title' => 'Checkout',
            'cart'  => $cartModel->getCartByUser($user_id),
        ];

        return view('checkout', $data);
    }

    public function proses_checkout() {
    $cartModel = new \App\Models\ModelCart();
    $checkoutModel = new \App\Models\ModelCheckout();
    $user_id = session()->get('user_id');

    // 1. Ambil semua item di keranjang user
    $cartItems = $cartModel->where('user_id', $user_id)->findAll();
    if (!$cartItems) return redirect()->back()->with('error', 'Keranjang kosong');

    // 2. Gabungkan parcel_id menjadi satu string (misal: "1,4,5")
    $all_parcel_ids = implode(',', array_column($cartItems, 'parcel_id'));

    // 3. Proses upload bukti pembayaran
    $file = $this->request->getFile('payment_proof');
    $fileName = $file->getRandomName();
    $file->move('uploads/pembayaran', $fileName);

    // 4. Simpan ke database
    $checkoutModel->insert([
        'user_id'       => $user_id,
        'parcel_id'     => $all_parcel_ids, // Menyimpan banyak ID sekaligus
        'nama'          => $this->request->getPost('nama'),
        'alamat'        => $this->request->getPost('alamat'),
        'whatsapp'      => $this->request->getPost('whatsapp'),
        'gmap_link'     => $this->request->getPost('gmap_link'),
        'total_harga'   => $this->request->getPost('total_harga'),
        'payment_proof' => $fileName,
        'status'        => 'Menunggu Pembayaran',
        'tanggal_pesan' => date('Y-m-d H:i:s')
    ]);

    // 5. Kosongkan keranjang setelah checkout berhasil
    $cartModel->where('user_id', $user_id)->delete();

    return redirect()->to(base_url('user/cart'))->with('success', 'Pesanan Berhasil dikirim!');
}

    



}
