<?php

namespace App\Models;

use App\Models\Scopes\OutletScope;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'outlet_id', 'pelanggan_id', 'kode_invoice', 'member_id', 'tanggal', 
        'batas_waktu', 'tanggal_bayar', 'biaya_tambahan', 'diskon', 
        'pajak', 'status', 'dibayar', 'user_id'
    ];
    protected $casts = [
        'tanggal' => 'date',
        'batas_waktu' => 'date', 
        'tanggal_bayar' => 'date',
        'biaya_tambahan' => 'decimal:2',
        'diskon' => 'decimal:2',
        'pajak' => 'decimal:2',
    ];
    public function outlet()
    {
        return $this->belongsTo(Outlet::class, 'outlet_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new OutletScope());
    }
}
