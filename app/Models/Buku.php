<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id_buku';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['id_buku','judul_buku','pengarang_buku','penerbit_buku','tahun_terbit','jumlah_buku'];
}
