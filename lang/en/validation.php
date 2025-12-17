<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted'             => 'The :attribute must be accepted.',
    'active_url'           => 'The :attribute is not a valid URL.',
    'after'                => 'The :attribute must be a date after :date.',
    'after_or_equal'       => 'The :attribute must be a date after or equal to :date.',
    'alpha'                => 'The :attribute may only contain letters.',
    'alpha_dash'           => 'The :attribute may only contain letters, numbers, and dashes.',
    'alpha_num'            => 'The :attribute may only contain letters and numbers.',
    'array'                => 'The :attribute must be an array.',
    'before'               => 'The :attribute must be a date before :date.',
    'before_or_equal'      => 'The :attribute must be a date before or equal to :date.',
    'between'              => [
        'numeric' => 'The :attribute must be between :min and :max.',
        'file'    => 'The :attribute must be between :min and :max kilobytes.',
        'string'  => 'The :attribute must be between :min and :max characters.',
        'array'   => 'The :attribute must have between :min and :max items.',
    ],
    'boolean'              => 'The :attribute field must be true or false.',
    'confirmed'            => 'The :attribute confirmation does not match.',
    'date'                 => 'The :attribute is not a valid date.',
    'date_format'          => 'The :attribute does not match the format :format.',
    'different'            => 'The :attribute and :other must be different.',
    'digits'               => 'The :attribute must be :digits digits.',
    'digits_between'       => 'The :attribute must be between :min and :max digits.',
    'dimensions'           => 'The :attribute has invalid image dimensions.',
    'distinct'             => 'The :attribute field has a duplicate value.',
    'email'                => 'The :attribute must be a valid email address.',
    'exists'               => 'The selected :attribute is invalid.',
    'file'                 => 'The :attribute must be a file.',
    'filled'               => 'The :attribute field is required.',
    'image'                => 'The :attribute must be an image.',
    'in'                   => 'The selected :attribute is invalid.',
    'in_array'             => 'The :attribute field does not exist in :other.',
    'integer'              => 'The :attribute must be an integer.',
    'ip'                   => 'The :attribute must be a valid IP address.',
    'json'                 => 'The :attribute must be a valid JSON string.',
    'max'                  => [
        'numeric' => 'The :attribute may not be greater than :max.',
        'file'    => 'The :attribute may not be greater than :max kilobytes.',
        'string'  => 'The :attribute may not be greater than :max characters.',
        'array'   => 'The :attribute may not have more than :max items.',
    ],
    'mimes'                => 'The :attribute must be a file of type: :values.',
    'mimetypes'            => 'The :attribute must be a file of type: :values.',
    'min'                  => [
        'numeric' => 'The :attribute must be at least :min.',
        'file'    => 'The :attribute must be at least :min kilobytes.',
        'string'  => 'The :attribute must be at least :min characters.',
        'array'   => 'The :attribute must have at least :min items.',
    ],
    'not_in'               => 'The selected :attribute is invalid.',
    'numeric'              => 'The :attribute must be a number.',
    'present'              => 'The :attribute field must be present.',
    'regex'                => 'The :attribute format is invalid.',
    'required'             => 'The :attribute field is required.',
    'required_if'          => 'The :attribute field is required when :other is :value.',
    'required_unless'      => 'The :attribute field is required unless :other is in :values.',
    'required_with'        => 'The :attribute field is required when :values is present.',
    'required_with_all'    => 'The :attribute field is required when :values is present.',
    'required_without'     => 'The :attribute field is required when :values is not present.',
    'required_without_all' => 'The :attribute field is required when none of :values are present.',
    'same'                 => 'The :attribute and :other must match.',
    'size'                 => [
        'numeric' => 'The :attribute must be :size.',
        'file'    => 'The :attribute must be :size kilobytes.',
        'string'  => 'The :attribute must be :size characters.',
        'array'   => 'The :attribute must contain :size items.',
    ],
    'string'               => 'The :attribute must be a string.',
    'timezone'             => 'The :attribute must be a valid zone.',
    'unique'               => 'The :attribute has already been taken.',
    'uploaded'             => 'The :attribute failed to upload.',
    'url'                  => 'The :attribute format is invalid.',
    'phone_invalid'        => 'The :attribute is invalid',
    'name_invalid'         => 'The :attribute is invalid',
    'password_invalid_strength'         => 'The :attribute should contain Upper case litters, Lower case litters, numbers and to be 6 characters at least. ',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
        'image' => [
            'max' => 'Max 10 Photos'
        ],
        'captcha'    => [
            'captcha' => ':attribute Misfit',
        ],
        'phone'      => [
            'regex' => 'Phone number is incorrect'
        ],
        'agreements' => [
            'accepted' => 'You must agree to the terms and site policy'
        ],
        'birth_date' => [
            'before'  => 'You must be over 16 years old'
        ],
        'password' => [
            'regex' => 'Password must contain capital letters, small letters and numbers with at least 8 characters',
            'required' => 'Password must contain capital letters, small letters and numbers with at least 8 characters',
            'min' => 'Password must contain capital letters, small letters and numbers with at least 8 characters'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap attribute place-holders
    | with something more reader friendly such as E-Mail Address instead
    | of "email". This simply helps us make messages a little cleaner.
    |
    */

    'attributes' => [
        "country_id"  => 'Country',
        "area_id"     => 'Area',
        "city_id"     => 'City',
        'financial'   => 'financial',
        'start_at'    => 'Start At',
        'end_at'      => 'end At',
        'paid_amount' => 'paid amount',
        "question_en" => "Question In English",
        "answer_en" => "Answer In English",
        "question_ar" => "Question In Arabic",
        "answer_ar" => "Answer In Arabic",
        "name_en" => "Name In English",
        "name_ar" => "Name In Arabic",
        "Arabic" => "Name In Arabic",
        'about_you' => 'About you',
        //experience
        'category' => 'category',
        'guest_space_title' => 'guests space',
        'title_en' => 'experience title in english',
        'title_ar' => 'experience title in arabic',
        'description_en' => 'experience description in english',
        'description_ar' => 'experience description in arabic',
        'bring_status' => 'guest bring',
        'bring_describe' => 'guest bring describe',
        'min_guests' => 'Minimum number of guests',
        'max_guests' => 'Maximum number of guests number of guestsguests',
        'price' => 'price',
        'start_time' => 'Start time',
        'end_time' => 'End time',
        'all_months' => 'months',
        'all_days' => 'days',
        'notice_period_cancellation' => 'guests cancel before',
        'full_address' => 'your full address',
        'long' => 'coordinates',
        'lat' => 'coordinates',
        'image' => 'image',
        //register
        'first_name'=> 'first name',
        //latest
        'many_gentlemen'=> 'many gentlemen',
        'many_ladies'=> 'many ladies',
        'many_children'=> 'many children',
        'amenity*'=> 'amenity',
        'code'=> 'code',
        'notes'=> 'notes',
        'category_name'=> 'category name',
        'selected_experience_type_booking'=> 'Selected Experience Type Booking',
        //step2
        'arabic_title' => 'Arabic Title',
        'english_title' => 'English Title',
        'arabic_description' => 'Arabic Description',
        'english_description' => 'English Description',
        'full_day_enabled' => 'Full Day Enabled',
        'full_day_max_number_guests' => 'Full Day Max Number of Guests',
        'full_day_price_before_tax' => 'Full Day Price Before Tax',
        'full_day_allow_special_price' => 'Full Day Allow Special Price',
        'full_day_special_price_before_tax' => 'Full Day Special Price Before Tax',
        'full_day_days_selected' => 'Full Day Days Selected',
        'full_day_check_in_time' => 'Full Day Check-In Time',
        'full_day_check_out_time' => 'Full Day Check-Out Time',
        'day_use_enabled' => 'Day Use Enabled',
        'day_use_max_number_guests' => 'Day Use Max Number of Guests',
        'day_use_price_before_tax' => 'Day Use Price Before Tax',
        'day_use_allow_special_price' => 'Day Use Allow Special Price',
        'day_use_special_price_before_tax' => 'Day Use Special Price Before Tax',
        'day_use_days_selected' => 'Day Use Days Selected',
        'day_use_from_time' => 'Day Use From Time',
        'day_use_to_time' => 'Day Use To Time',
        //step3
        'special_request_name_arabic' => 'special request name in Arabic',
        'special_request_name_english' => 'special request name in English',
        'all_year_enabled' => 'all year enabled',
        'allow_special_months' => 'allow special months',
        'special_months_selected' => 'special months selected',
        'all_week_enabled' => 'all week enabled',
        'allow_special_days' => 'allow special days',
        'special_days_selected' => 'special days selected',
        'amenity_name_arabic' => 'amenity name in Arabic',
        'amenity_name_english' => 'amenity name in English',
        'amenity_price' => 'amenity price',
        'amenity_quantity' => 'amenity quantity',
        "At least one of all year or special months must be enabled." => "At least one of all year or special months must be enabled.",
        "At least one of all week or special days must be enabled." => "At least one of all week or special days must be enabled.",
        "promo_code" => "promo code",
        
        // Experience Update Second Step fields
        "offer_food" => "offer food",
        "menu_ar" => "menu in Arabic",
        "menu_en" => "menu in English",
        "is_stay_enabled" => "stay enabled",
        "stay.description_en" => "stay description in English",
        "stay.description_ar" => "stay description in Arabic",
        "stay.permit_number" => "stay permit number",
        "stay.id_number" => "stay ID number",
        "stay.min_guest_number" => "stay minimum guest number",
        "stay.max_guest_number" => "stay maximum guest number",
        "stay.price_per_day_before" => "stay price per day before tax",
        "stay.has_special_price" => "stay has special price",
        "stay.special_price_before" => "stay special price before tax",
        "stay.special_days" => "stay special days",
        "stay.check_in_out" => "stay check-in/check-out times",
        "stay.check_in_out.*.check_in" => "check-in time",
        "stay.check_in_out.*.check_out" => "check-out time",
        "is_experience_enabled" => "experience enabled",
        "experience.is_group_booking_enabled" => "experience group booking enabled",
        "experience.description_en" => "experience description in English",
        "experience.description_ar" => "experience description in Arabic",
        "experience.max_guest_number" => "experience maximum guest number",
        "experience.min_guest_number" => "experience minimum guest number",
        "experience.price_per_day_before" => "experience price per day before tax",
        "experience.has_special_price" => "experience has special price",
        "experience.special_price_before" => "experience special price before tax",
        "experience.special_days" => "experience special days",
        "experience.check_in_out" => "experience check-in/check-out times",
        "experience.check_in_out.*.check_in" => "check-in time",
        "experience.check_in_out.*.check_out" => "check-out time",
    ],
];
