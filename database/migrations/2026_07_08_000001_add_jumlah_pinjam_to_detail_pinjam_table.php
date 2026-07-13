<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('detail_pinjam', function (Blueprint $table) {
            $table->integer('jumlah_pinjam')->default(1)->after('id_buku');
        });
    }

    public function down()
    {
        Schema::table('detail_pinjam', function (Blueprint $table) {
            $table->dropColumn('jumlah_pinjam');
        });
    }
};
