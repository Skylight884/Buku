<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'pinjam';
    protected $primaryKey = 'id_transaksi';
    public $incrementing = false;
    public $timestamps = true;
    
    protected $fillable = [
        'id_transaksi',
        'id_anggota',
        'kode_buku',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'id_anggota', 'id');
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota');
    }
    
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'kode_buku');
    }
}
