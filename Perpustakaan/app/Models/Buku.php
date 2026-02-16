<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';   
    protected $primaryKey = 'kode_buku';
    public $incrementing = false;
    public $timestamps = false;
    
    protected $fillable = [
        'kode_buku',
        'judul_buku',
        'pengarang',
        'penerbit',
        'tahun'
    ];
    
    public function pinjams()
    {
        return $this->hasMany(Pinjam::class, 'kode_buku');
    }
}
