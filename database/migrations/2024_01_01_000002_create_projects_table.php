<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_en')->nullable(); // English title
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('description_en')->nullable(); // English description
            $table->string('image')->nullable();
            $table->json('gallery')->nullable(); // Multiple images
            $table->string('url')->nullable(); // Live demo URL
            $table->string('github_url')->nullable();
            $table->json('technologies')->nullable(); // ['Laravel', 'Vue.js', etc.]
            $table->string('category')->nullable(); // Web, Mobile, Design, etc.
            $table->date('project_date')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
