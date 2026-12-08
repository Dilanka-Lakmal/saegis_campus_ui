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
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category'); // e.g., Academic & Research, Clubs & Societies, Sports, Campus Events, Global Partnerships
            $table->text('excerpt'); // Short 2-line summary for cards
            $table->longText('content'); // Full rich article description
            $table->string('main_image'); // Cover image path/URL
            $table->date('published_date'); // Proper DATE column for accurate chronological sorting
            $table->string('location')->nullable(); // e.g., "8th Floor Auditorium, Saegis Campus"
            $table->string('organizer')->nullable(); // e.g., "Tourism Club", "Faculty of Computing"
            $table->boolean('is_featured')->default(false); // Pin top story to hero spotlight
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'published_date']);
            $table->index('category');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
