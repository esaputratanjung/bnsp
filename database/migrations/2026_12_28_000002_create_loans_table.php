<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('users'); // foreign key otomatis berindeks di MySQL
            $table->foreignId('officer_id')->constrained('users');
            $table->date('loan_date');
            $table->date('due_date');
            $table->timestamp('returned_at')->nullable();
            $table->timestamps();
        });

        // Satu peminjaman bisa berisi banyak koleksi.
        Schema::create('item_loan', function (Blueprint $table) {
            $table->foreignId('loan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained();
            $table->primary(['loan_id', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_loan');
        Schema::dropIfExists('loans');
    }
};
