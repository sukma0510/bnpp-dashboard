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
    Schema::create('desa', function (Blueprint $table) {
        $table->id();
        $table->string('kpp_ppkp');
        $table->string('provinsi');
        $table->string('kabupaten');
        $table->string('kecamatan');
        $table->string('desa');
        $table->string('status_idm_2024')->nullable();
        $table->string('status_idm_2025')->nullable();
        $table->string('kode3')->nullable();
        $table->decimal('latitude', 10, 6);
        $table->decimal('longitude', 10, 6);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('desa');
    }
};
