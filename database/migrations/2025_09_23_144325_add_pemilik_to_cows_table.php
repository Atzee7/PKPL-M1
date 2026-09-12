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
        if (! Schema::hasColumn('cows', 'pemilik')) {
            Schema::table('cows', function (Blueprint $table) {
                $table->string('pemilik')->after('kode_sapi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('cows', 'pemilik')) {
            Schema::table('cows', function (Blueprint $table) {
                $table->dropColumn('pemilik');
            });
        }
    }

};
