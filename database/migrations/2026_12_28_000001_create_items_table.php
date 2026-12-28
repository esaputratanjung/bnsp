<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20); // "book" atau "magazine"
            $table->string('title')->index(); // indeks: katalog selalu diurutkan judul
            $table->string('creator');
            $table->unsignedSmallInteger('year');
            $table->string('edition', 50)->nullable(); // khusus majalah
            $table->unsignedInteger('stock');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
