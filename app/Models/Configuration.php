<?php

namespace App\Models;

class Configuration extends Setting
{
    protected $table = "settings";

    const FILLABLE = [
        'about_us_en', 'about_us_ar',
        'privacy_en', 'privacy_ar',
        'terms_en', 'terms_ar',
        'contact_number', 'contact_email', 'contact_address', 'whatsapp_number', 'dynamic_commission',
        'media_image', 'media_title_en', 'media_title_ar', 'media_description_en', 'media_description_ar',
    ];

    public static function set($key, $value = null)
    {
        if (is_string($key)) self::set($key, $value);

        if (is_array($key)) {
            $settings = $key;

            foreach ($settings as $key => $setting) {
                parent::set($key, $setting);
            }
        }

        self::save();

    }

    public static function get($key = null)
    {
        if ($key != null) {
            return parent::where("key", $key)->value("value") ?? null;
        }
        return parent::whereIn("key", self::FILLABLE)->get();
    }
}
