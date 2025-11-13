<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $primaryKey = 'no_bon';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'no_bon', 
        'id_kasir',
        'id_member',
        'diskon',
        'tgl', 
        'total',
        'bayar', 
        'kembalian'
    ];

    //relasi primary ke dari member dan user
    public function user()
    {
        return $this->belongsTo(User::class, 'id_kasir');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_member');
    }

    //relasi ke penjualan
    public function detailPenjualans()
    {
        return $this->hasMany(Detail::class, 'no_bon');
    }
}
