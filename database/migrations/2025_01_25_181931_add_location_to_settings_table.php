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
        \Illuminate\Support\Facades\DB::table("settings")->insert([
            "key"   => "location",
            "value" => "24.7136,46.6753"
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
