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
        Schema::create('adopsis', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->constrained('users');
            $table->string('pet_id')->constrained('pets');
            $table->string('username_full_name');
            $table->integer('no_hp_user');
            $table->string('email');
            $table->enum('status_adopsi', ['ready', 'care']);
            $table->text('admin_note');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adopsis');
    }
};
