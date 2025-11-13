<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{

    protected $primaryKey = 'id_member';
    protected $fillable = [
        'nama',
        'no_tlp',
        'tgl_daftar',
        'status',
        'member'
    ];

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'id_member');
    }
}
