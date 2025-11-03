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
        Schema::create('childrecords', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('age')->nullable();
            $table->text('gender')->nullable();
            $table->text('vaccinetype')->nullable();
            $table->string('image')->nullable();
         $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('childrecords');
    }
};
