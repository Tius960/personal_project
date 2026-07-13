<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KepalaSekolah extends Model
{
    protected $table = 'kepala_sekolah';
    protected $primaryKey = 'id_kepsek';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['id_kepsek','username_kepsek','password_kepsek'];
}
