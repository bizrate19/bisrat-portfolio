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
    Schema::create('social_links', function (Blueprint $table) {
        $table->id();
        $table->string('platform'); // e.g., Telegram, Instagram
        $table->string('url');      // The full link
        $table->string('icon');     // The SVG path or icon name
        $table->boolean('is_active')->default(true); // Enable/Disable toggle
        $table->integer('sort_order')->default(0);   // To control the display order
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_links');
    }
};
