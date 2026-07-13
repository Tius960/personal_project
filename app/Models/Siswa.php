<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['id_siswa','username_siswa','password_siswa','nama_siswa','no_telp','alamat','kelas'];
}
