<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('kegiatans', function (Blueprint $table) {
        $table->foreignId('narasumber_id')
              ->nullable()
              ->constrained('narasumbers')
              ->onDelete('set null');
    });
}

public function down()
{
    Schema::table('kegiatans', function (Blueprint $table) {
        $table->dropForeign(['narasumber_id']);
        $table->dropColumn('narasumber_id');
    });
}
};
