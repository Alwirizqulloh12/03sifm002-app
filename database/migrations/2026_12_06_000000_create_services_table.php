<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');                 // nama layanan
            $table->string('category');              // kategori (Case, Bezel, Bracelet, dst.)
            $table->string('suitable_for');          // cocok untuk bagian/jenis jam
            $table->decimal('price', 12, 2);         // harga mulai dari
            $table->string('image')->nullable();
            $table->text('description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
