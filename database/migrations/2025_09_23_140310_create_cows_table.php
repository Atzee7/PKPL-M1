<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('cows', function (Blueprint $table) {
    $table->id();
    $table->string('kode_sapi')->unique();
    $table->string('pemilik');
    $table->enum('status_pmk', ['belum_diperiksa', 'sehat', 'suspect'])->default('belum_diperiksa');
    $table->timestamps();
});

}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cows');
    }
};
