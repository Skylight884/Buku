<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $primaryKey = 'nis';
    public $incrementing = false;
    public $timestamps = true;
    
    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'jurusan',
        'username',
        'pass'
    ];
}
