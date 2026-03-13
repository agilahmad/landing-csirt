<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedoman_teknis', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('platform');
            $table->text('icon')->nullable();
            $table->string('title');
            $table->string('file_path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedoman_teknis');
    }
};