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
       Schema::create('about_us', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('tagline1')->nullable();
            $table->string('tagline2')->nullable();
            $table->string('title1')->nullable();
            $table->string('title')->nullable();
            $table->longText('desc')->nullable();
            $table->string('background_image')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_us');
    }
};
