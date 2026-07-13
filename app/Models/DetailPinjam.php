<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPinjam extends Model
{
    protected $table = 'detail_pinjam';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['id_pinjam','id_buku','jumlah_pinjam','keterangan'];
}
