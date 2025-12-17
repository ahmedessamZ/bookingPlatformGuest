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
        Schema::create('blog', function (Blueprint $table) {
            $table->uuid("id")->primary();
            $table->string('title_ar');
            $table->string('title_en');
            $table->string('slug')->unique(); // blog_slug_unique
            $table->text('content_ar')->nullable();
            $table->text('content_en')->nullable();
            $table->foreignUuid('author_id') // blog_author_id_foreign
            ->constrained('authors')
                ->onDelete('cascade');
            $table->boolean('status')->default(true);
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_cover')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog');
    }
};
