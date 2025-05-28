<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // database/migrations/xxxx_xx_xx_create_threads_table.php
        Schema::create('threads', function (Blueprint $table) {
            $table->id();  // Menambahkan kolom ID sebagai primary key
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');  // Kolom untuk judul pertanyaan
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');  // Kolom untuk kategori
            $table->text('description')->nullable();  // Kolom untuk deskripsi pertanyaan (textarea)
            $table->binary('image')->nullable();
            $table->timestamps();  // Kolom untuk created_at dan updated_at
        });
        DB::statement('ALTER TABLE threads MODIFY image LONGBLOB NULL');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('threads');
    }
};
