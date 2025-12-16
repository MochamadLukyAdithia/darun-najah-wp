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
        Schema::create('statistiks', function (Blueprint $table) {
            $table->id("id_statistik");
            $table->integer('santri_putra');
            $table->integer('santri_putri');
            $table->integer('lembaga_pendidikan');
            $table->integer('pengajar');
            $table->integer('ekstra_kurikuler');
            $table->integer('unit_usaha');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statistiks');
    }
};
