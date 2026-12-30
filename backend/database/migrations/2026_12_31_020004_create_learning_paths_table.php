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
        Schema::create('learning_paths', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('slug', 160)->unique();
            $table->text('description');
            $table->string('level', 30);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('learning_path_quantum_topic', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_path_id')->constrained()->cascadeOnDelete();
            $table->foreignId('quantum_topic_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->unique(['learning_path_id', 'quantum_topic_id'], 'lp_topic_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learning_path_quantum_topic');
        Schema::dropIfExists('learning_paths');
    }
};
