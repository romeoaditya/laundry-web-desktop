<?php
namespace App\Http\Controllers;

use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function print(Transaksi $transaksi)
    {
        return view('transaksi.print', compact('transaksi'));
    }
}

?>
