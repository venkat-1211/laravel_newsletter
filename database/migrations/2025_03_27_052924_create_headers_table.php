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
        Schema::create('headers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('layout_id');
            $table->enum('text_position', ['Left', 'Right'])->nullable();
            $table->string('text_value');
            $table->enum('logo_position', ['Left', 'Right']);
            $table->string('logo_name');
            $table->jsonb('styles')->nullable();
            $table->foreign('layout_id')->references('id')->on('layouts')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('headers');
    }
};
