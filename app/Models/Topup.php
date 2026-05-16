<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topup extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_game',
        'id_player',
        'nomor_hp',
        'jumlah_diamond',
        'harga',
        'status',
        'metode_pembayaran',
        'bukti_pembayaran'
    ];
}