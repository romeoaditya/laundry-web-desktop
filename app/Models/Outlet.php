<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    protected $fillable = ["nama", "alamat", "no_telp"];
    public function users()
    {
        return $this->hasMany(User::class, 'outlet_id');
    }

    public function pakets()
    {
        return $this->hasMany(Paket::class, 'outlet_id');
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'outlet_id');
    }
}
