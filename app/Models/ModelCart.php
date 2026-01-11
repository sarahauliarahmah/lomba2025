<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelCart extends Model
{
    protected $table            = 'cart';
    protected $primaryKey       = 'cart_id';
    protected $allowedFields    = ['user_id', 'parcel_id', 'harga', 'quantity', 'total_harga'];

    // Fungsi untuk mendapatkan detail keranjang beserta informasi parcel
    public function getCartByUser($user_id)
    {
        return $this->db->table('cart')
            ->select('cart.*, parcel.nama_parcel, parcel.foto')
            ->join('parcel', 'parcel.parcel_id = cart.parcel_id')
            ->where('user_id', $user_id)
            ->get()->getResultArray();
    }
}