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
        $currencies = [
            [
                "name_ar"   => "الريال السعودى",
                "name_en"   => "Saudi Riyal",
                "code"      => "SAR"
            ],
            [
                "name_ar"   => "الدولار الأمريكي",
                "name_en"   => "US Dollar",
                "code"      => "USD"
            ],
            [
                "name_ar"   => "اليوان الصيني",
                "name_en"   => "Chinese Yuan",
                "code"      => "CNY"
            ],
        ];
        foreach ($currencies as $currency) {
            \App\Models\Currency::updateOrCreate(
                [
                    "code"  => $currency["code"]
                ],
                $currency
            );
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
