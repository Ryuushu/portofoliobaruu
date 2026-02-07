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
        Schema::table('projects', function (Blueprint $table) {
            $table->index(['is_active', 'is_featured', 'order']);
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->index(['is_active', 'order']);
            $table->index('category');
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->index(['is_active', 'type', 'is_current']);
            $table->index('start_date');
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->index(['is_active', 'order']);
            $table->index('issue_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'is_featured', 'order']);
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'order']);
            $table->dropIndex(['category']);
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'type', 'is_current']);
            $table->dropIndex(['start_date']);
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'order']);
            $table->dropIndex(['issue_date']);
        });
    }
};
