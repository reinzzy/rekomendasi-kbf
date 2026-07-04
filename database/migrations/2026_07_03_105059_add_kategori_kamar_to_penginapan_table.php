<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('penginapan', function (Blueprint $table) {
            $table->string('kategori_kamar')->nullable()->after('tipe_kamar');
        });
    }

    public function down()
    {
        Schema::table('penginapan', function (Blueprint $table) {
            $table->dropColumn('kategori_kamar');
        });
    }
};
