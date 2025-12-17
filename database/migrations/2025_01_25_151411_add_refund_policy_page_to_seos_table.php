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
        \App\Models\Seo::create([
            "id"            => \App\Enum\SeoTypes::REFUND_POLICY->value,
            "type"          => \App\Enum\SeoTypes::REFUND_POLICY->value,
            "meta_title"    => "Refund Policy",
            "meta_title_ar" => "سياسة الاسترجاع",
            "meta_desc"     => "Refund Policy",
            "meta_desc_ar"  => "سياسة الاسترجاع",
            "meta_key"      => "Refund Policy,Return Policy,Money Back Guarantee,Refund Terms,Return and Refund Policy,Exchange Policy,Refund Process,Refund Guidelines,Return Instructions,Refund Terms and Conditions"
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
