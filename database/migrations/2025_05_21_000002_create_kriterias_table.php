<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriterias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periodes')->cascadeOnDelete();
            $table->string('kode', 10);
            $table->string('nama');
            $table->decimal('bobot', 8, 4);
            $table->enum('jenis', ['benefit', 'cost']);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }  

    public function down(): void
    {
        Schema::dropIfExists('kriterias');
    }
};
