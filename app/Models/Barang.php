<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{

    protected $primaryKey ='kd_barang';
    
    //incermennya di hilangin
    public $incrementing = false;

    //primari key tipe string
    protected $keyType = 'string'; 

    protected $fillable = [
        'kd_barang',
        'nama_barang',
        'harga_barang',
        'satuan',
        'stok',
        'photo'
    ];

        //relasi ke penjualan
    public function detailPenjualans()
    {
        return $this->hasMany(Detail::class, 'kd_barang');
    }

    
}
