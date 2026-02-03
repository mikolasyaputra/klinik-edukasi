<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            $table->enum('status', ['aktif','nonaktif'])
                  ->default('aktif')
                  ->after('tanggal');
        });
    }

    public function down()
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
