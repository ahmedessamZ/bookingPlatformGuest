<?php

use App\Enum\ExperienceType;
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
        Schema::create('experience_times', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('experience_id')->references('id')->on('experiences')->onDelete('cascade');
            $table->enum('type',[
                ExperienceType::EXPERIENCE->value,
                ExperienceType::STAY->value
            ]);
            $table->time('check_in');
            $table->time('check_out');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('experience_times', function (Blueprint $table) {
            $table->dropForeign(['experience_id']);
        });
        Schema::dropIfExists('experience_times');
    }
};
