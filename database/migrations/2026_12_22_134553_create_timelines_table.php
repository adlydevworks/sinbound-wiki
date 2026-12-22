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
        Schema::create('timelines', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('era'); // contoh: Heian Period, Modern Era, Final Defamation Arc
            $table->string('year_label')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->foreignId('related_entry_id')->nullable()->constrained('entries')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timelines');
    }
};
