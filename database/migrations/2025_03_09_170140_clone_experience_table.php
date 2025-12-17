<?php

use App\Enum\ExperienceType;
use App\Models\Experience;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $experiences = Experience::all();
        $data = [];

        foreach ($experiences->chunk(100) as $chunk) {
            foreach ($chunk as $experience) {
                if ($experience->is_day_use_enabled && $experience->is_full_day_enabled) {
                    $data[] = [
                        'id' => Str::uuid(),
                        'experience_id' => $experience->id,
                        'type' => ExperienceType::EXPERIENCE->value,
                        'check_in' => Carbon::parse($experience->start_time)->format('H:i:s'),
                        'check_out' => Carbon::parse($experience->end_time)->format('H:i:s'),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $data[] = [
                        'id' => Str::uuid(),
                        'experience_id' => $experience->id,
                        'type' => ExperienceType::STAY->value,
                        'check_in' => Carbon::parse($experience->full_day_check_in_time)->format('H:i:s'),
                        'check_out' => Carbon::parse($experience->full_day_check_out_time)->format('H:i:s'),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                } elseif ($experience->is_day_use_enabled) {
                    $data[] = [
                        'id' => Str::uuid(),
                        'experience_id' => $experience->id,
                        'type' => ExperienceType::EXPERIENCE->value,
                        'check_in' => Carbon::parse($experience->start_time)->format('H:i:s'),
                        'check_out' => Carbon::parse($experience->end_time)->format('H:i:s'),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                } else {
                    $data[] = [
                        'id' => Str::uuid(),
                        'experience_id' => $experience->id,
                        'type' => ExperienceType::STAY->value,
                        'check_in' => Carbon::parse($experience->full_day_check_in_time)->format('H:i:s'),
                        'check_out' => Carbon::parse($experience->full_day_check_out_time)->format('H:i:s'),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            DB::table('experience_times')->insert($data);
            $data = [];
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
