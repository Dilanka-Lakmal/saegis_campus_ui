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
    Schema::create('staff_profile_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('staff_member_id')->constrained('staff_members')->cascadeOnDelete();
        $table->string('section')->index();       // 'qualifications', 'publications', ...
        $table->string('title');                  // main line of the entry
        $table->text('description')->nullable();  // extra details
        $table->string('year')->nullable();
        $table->string('url')->nullable();        // e.g. link to a publication
        $table->unsignedInteger('sort_order')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_profile_items');
    }
};
