<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pinjam extends Model
{
    protected $table = 'pinjam';
    protected $primaryKey = 'id_transaksi';
    public $incrementing = false;
    public $timestamps = true;
    
    protected $fillable = [
        'id_transaksi',
        'kode_buku',
        'id_anggota',
        'tanggal_pinjam',
        'tanggal_kembali'
    ];
    
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'kode_buku');
    }
    
    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota');
    }
}
