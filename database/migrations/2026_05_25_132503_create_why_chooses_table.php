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
        Schema::create('why_chooses', function (Blueprint $table) {

            $table->id();

            $table->string('small_title')->nullable();

            $table->string('title')->nullable();

            $table->string('main_heading')->nullable();

            $table->text('description')->nullable();

            $table->text('bottom_description')->nullable();

            $table->string('video_image')->nullable();

            $table->string('video_link')->nullable();

            $table->string('button_text')->nullable();

            $table->string('button_link')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('why_chooses');
    }
};