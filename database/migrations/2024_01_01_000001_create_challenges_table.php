<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('challenges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('category', [
                'habits', 'fitness', 'productivity', 'reading', 'savings', 'other'
            ])->default('other');
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('medium');
            $table->integer('target_days')->default(30);
            $table->integer('current_streak')->default(0);
            $table->boolean('is_completed')->default(false);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('challenges');
    }
};