<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeris', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kategori_id')->nullable(); // relasi ke kategoris
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('gambar');
            $table->timestamps();

            $table->foreign('kategori_id')
                ->references('id')
                ->on('kategoris')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeris');
    }
};
