<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelCheckout extends Model
{
    protected $table            = 'checkout';
    protected $primaryKey       = 'checkout_id';
    protected $allowedFields    = [
        'user_id', 
        'parcel_id', 
        'nama', 
        'alamat', 
        'whatsapp', 
        'gmap_link', 
        'total_harga', 
        'status', 
        'tanggal_pesan', 
        'payment_proof'
    ];
}