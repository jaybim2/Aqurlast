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
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->string('jurusan');
            $table->integer('nomor');
            $table->string('tema');
            $table->string('theme_code')->unique();
            $table->string('primary_color');
            $table->string('secondary_color');
            $table->string('accent_color');
            $table->string('background_color');
            $table->string('text_color');
            $table->string('font_heading');
            $table->string('font_body');
            $table->string('card_style');
            $table->string('animation');
            $table->text('tagline')->nullable();
            $table->string('foto_kelas')->nullable();
            $table->text('pesan_wali_kelas')->nullable();
            $table->string('wali_kelas')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->integer('sort_order');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
