<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelParcel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'parcel';
    protected $primaryKey       = 'parcel_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['parcel_id', 'nama_parcel', 'stock', 'harga', 'foto'];
}
?>