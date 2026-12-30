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
        Schema::table('quantum_topics', function (Blueprint $table) {
            $table->string('prerequisites')->nullable()->after('summary');
            $table->text('learning_outcomes')->nullable()->after('prerequisites');
            $table->boolean('is_bookmarked')->default(false)->after('published');
            $table->unsignedInteger('completion_count')->default(0)->after('is_bookmarked');
            $table->unsignedInteger('views_count')->default(0)->after('completion_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quantum_topics', function (Blueprint $table) {
            $table->dropColumn([
                'prerequisites',
                'learning_outcomes',
                'is_bookmarked',
                'completion_count',
                'views_count',
            ]);
        });
    }
};
