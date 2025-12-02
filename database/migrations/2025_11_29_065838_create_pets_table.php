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
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->string('nama_hewan');
            $table->string('pet_type_id')->constrained('pet_type');
            $table->enum('gender', ['jantan', 'betina']);
            $table->string('deskripsi');
            $table->enum('status', ['ready', 'care']);
            $table->string('gambar_hewan');
            $table->string('umur');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
