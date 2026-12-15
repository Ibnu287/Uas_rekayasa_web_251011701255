<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fashions', function (Blueprint $table) {
            $table->id();
            $table->string('gambar');
            $table->string('nama_item');
            $table->string('ukuran');
            $table->string('warna');
            $table->string('brand');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fashions');
    }
};