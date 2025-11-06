<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('therapy_gpio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('therapy_id')->constrained()->onDelete('cascade');
            $table->foreignId('gpio_id')->constrained()->onDelete('cascade');
            $table->integer('inicio');
            $table->integer('duracion');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('therapy_gpio');
    }
};