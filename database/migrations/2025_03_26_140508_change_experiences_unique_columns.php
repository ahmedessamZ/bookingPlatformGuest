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
        Schema::table('experiences', function (Blueprint $table) {
            // Drop old unique constraints
            $table->dropUnique(['slug_ar']);

            // Add new composite unique constraints
            $table->unique(['slug_ar', 'deleted_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            // Rollback changes: Remove composite unique constraints
            $table->dropUnique(['slug_ar', 'deleted_at']);

            // Restore old unique constraints
            $table->unique('slug_ar');
        });
    }
};
