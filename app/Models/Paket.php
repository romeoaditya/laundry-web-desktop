<?php

namespace App\Models;

use App\Models\Scopes\OutletScope;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $fillable = ["outlet_id", "jenis_paket", "nama_paket", "harga"];
    public function outlet(){
        return $this->belongsTo(Outlet::class);
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new OutletScope());
    }
}
