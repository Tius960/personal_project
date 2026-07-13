<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_pinjam';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['id_pinjam','id_anggota','id_buku','tgl_pinjam','tgl_pengembalian'];

    public function anggota()
    {
        return $this->belongsTo(\App\Models\Anggota::class, 'id_anggota', 'id_anggota');
    }

    public function buku()
    {
        return $this->belongsTo(\App\Models\Buku::class, 'id_buku', 'id_buku');
    }

    public function detail()
    {
        return $this->hasOne(\App\Models\DetailPinjam::class, 'id_pinjam', 'id_pinjam');
    }
}
