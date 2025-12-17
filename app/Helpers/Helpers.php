<?php

use App\Models\Configuration;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\DB;
use Lunaweb\RecaptchaV3\Facades\RecaptchaV3;

if (!function_exists('is_true')) {

    /**
     * Checks if a value exists in an array in a case-insensitive manner
     *
     * @param mixed $value
     * @return bool true if needle is found in the array,
     * false otherwise
     */
    function is_true($value)
    {
        if (is_array($value))
            return count($value) > 0;

        return !!$value;
    }
}

if (!function_exists('is_associative_array')) {

    /**
     * Checks if a value exists in an array in a case-insensitive manner
     *
     * @param array $array
     * @return bool true if needle is found in the array,
     * false otherwise
     */
    function is_associative_array(array $array): bool
    {
        return (is_array($array) && !is_numeric(implode("", array_keys($array))));
    }
}

if (!function_exists('has_permission')) {

    /**
     * determind if user has permission to access specific function
     *
     * @param array $ability
     * @return bool
     */
    function has_permission(array $ability): bool
    {
        if (!auth('admin')->check()) return false;
        if (!auth('admin')->user()->can($ability["ability"])) {
            return false;
        }
        return true;
    }
}

if (!function_exists('is_permitted')) {

    /**
     * determind if user has permission to access specific function for blade
     *
     * @param array $ability
     * @return bool true if needle is found in the array,
     * false otherwise
     */
    function is_permitted(array $ability): bool
    {
        if (is_associative_array($ability))
            return has_permission($ability);

        $abilities = $ability;
        foreach ($abilities as $ability) {
            if (has_permission($ability)) return true;
        }
        return false;
    }
}

if (!function_exists('generateDateRange')) {

    /**
     * get all dates between 2 start and end date
     *
     * @param string $start_date
     * @param string $end_date
     * @param string $format
     * @return array true if needle is found in the array,
     * false otherwise
     */
    function generateDateRange(string $start_date, string $end_date, string $format = 'Y-m-d')
    {
        $start_date = Carbon::parse($start_date);
        $end_date = Carbon::parse($end_date);
        $dates = [];
        for ($date = $start_date; $date->lte($end_date); $date->addDay()) {
            $d = $date->format($format); //yyyy-mm-dd
            $dates[] = $d;
        }
        return $dates;
    }
}

if (!function_exists('getOtp')) {

    /**
     * generate otp code
     *
     * @return string
     */
    function generateOtp(): string
    {
        return config('app.debug') ? 123456 : rand(100000, 900000);
    }
}


if (!function_exists('getExperienceStepImg')) {
    /**
     * Get the appropriate image source based on the step value
     *
     * @param int $step
     * @param int $checkStep
     * @return string
     */
    function getExperienceStepImg(int $step, int $checkStep, string $title = '', string $subtitle = '', bool $isLastItem = false): string
    {
        $title = __('' . $title);
        $subtitle = __('' . $subtitle);
        $stepClass = $isLastItem ? '' : 'step step-dimmed';
        $activeClass = $isLastItem ? '' : 'step step-active';

        if ($step > $checkStep) {
            return '
                <p class="mb-1 font font-text-8"> ' . $title . ' </p>
            <div class="step">
                <img src="' . asset('images/people.svg') . '" alt="">
            </div>
            <p class="mb-1 font text-dark font-text-8 step-description">' . $subtitle . '</p>';
        } elseif ($step == $checkStep) {
            return '
                <p class="mb-1 font font-text-8"> ' . $title . ' </p>
            <div class="' . $activeClass . '">
                <img src="' . asset('images/people.svg') . '" alt="">
            </div>
            <p class="mb-1 font text-dark font-text-8 step-description">' . $subtitle . '</p>';
        } else {
            return '
                <p class="mb-1 font text-muted font-text-8"> ' . $title . ' </p>
            <div class="' . $stepClass . '">
                <img src="' . asset('images/people.svg') . '" alt="">
            </div>
            <p class="mb-1 font text-muted font-text-8 step-description">' . $subtitle . '</p>';
        }
    }
}


/**
 * @param $price
 * @param $currency
 * @return float
 */
function getPriceByCurrency($price, $currency): float
{
    if ($currency == null || strtoupper($currency) == "SAR") {
        $rate = 1;
    } else {
        $rate = Configuration::get($currency);
    }
    $convertedPrice = $price * $rate;

    return round($convertedPrice, 2);
}


/**
 * @param $model
 * @param $column
 * @param $locale
 */
function getLocalizedKey($model, string $column, $locale = 'en')
{
    if (!$model) {
        return '';
    }

    $locale = (request()->header('Accept-Language') ?? app()->getLocale());

    return $model[$column . '_' . $locale] ?? $model[$column];
}

function extractLazyLoadObjects(array $models): array
{
    $relations = [];

    foreach ($models as $model => $columns) {
        if (!$columns || !count($columns)) {
            $relations[] = $model;
            continue;
        }

        $columns = array_filter($columns, function ($value) {
            return !empty($value);
        });

        $columns = implode(',', $columns);
        $relations[] = $model . ":" . $columns;
    }
    return $relations;
}

function getIfSet($data, $key, $default = null)
{
    return isset($data[$key]) ? $data[$key] : $default;
}

function getCountryCodes()
{
    return
        [
            '93' => 'Afghanistan (+93)',
            '355' => 'Albania (+355)',
            '213' => 'Algeria (+213)',
            '1-684' => 'American Samoa (+1-684)',
            '376' => 'Andorra (+376)',
            '244' => 'Angola (+244)',
            '1-264' => 'Anguilla (+1-264)',
            '672' => 'Antarctica (+672)',
            '1-268' => 'Antigua and Barbuda (+1-268)',
            '54' => 'Argentina (+54)',
            '374' => 'Armenia (+374)',
            '297' => 'Aruba (+297)',
            '61' => 'Australia (+61)',
            '43' => 'Austria (+43)',
            '994' => 'Azerbaijan (+994)',
            '1-242' => 'Bahamas (+1-242)',
            '973' => 'Bahrain (+973)',
            '880' => 'Bangladesh (+880)',
            '1-246' => 'Barbados (+1-246)',
            '375' => 'Belarus (+375)',
            '32' => 'Belgium (+32)',
            '501' => 'Belize (+501)',
            '229' => 'Benin (+229)',
            '1-441' => 'Bermuda (+1-441)',
            '975' => 'Bhutan (+975)',
            '591' => 'Bolivia (+591)',
            '387' => 'Bosnia and Herzegovina (+387)',
            '267' => 'Botswana (+267)',
            '55' => 'Brazil (+55)',
            '246' => 'British Indian Ocean Territory (+246)',
            '673' => 'Brunei (+673)',
            '359' => 'Bulgaria (+359)',
            '226' => 'Burkina Faso (+226)',
            '257' => 'Burundi (+257)',
            '855' => 'Cambodia (+855)',
            '237' => 'Cameroon (+237)',
            '238' => 'Cape Verde (+238)',
            '1-345' => 'Cayman Islands (+1-345)',
            '236' => 'Central African Republic (+236)',
            '235' => 'Chad (+235)',
            '56' => 'Chile (+56)',
            '86' => 'China (+86)',
            '57' => 'Colombia (+57)',
            '269' => 'Comoros (+269)',
            '682' => 'Cook Islands (+682)',
            '506' => 'Costa Rica (+506)',
            '385' => 'Croatia (+385)',
            '53' => 'Cuba (+53)',
            '599' => 'Curacao (+599)',
            '357' => 'Cyprus (+357)',
            '420' => 'Czech Republic (+420)',
            '243' => 'Democratic Republic of the Congo (+243)',
            '45' => 'Denmark (+45)',
            '253' => 'Djibouti (+253)',
            '1-767' => 'Dominica (+1-767)',
            '1-809' => 'Dominican Republic (+1-809)',
            '593' => 'Ecuador (+593)',
            '20' => 'Egypt (+20)',
            '503' => 'El Salvador (+503)',
            '240' => 'Equatorial Guinea (+240)',
            '291' => 'Eritrea (+291)',
            '372' => 'Estonia (+372)',
            '251' => 'Ethiopia (+251)',
            '500' => 'Falkland Islands (+500)',
            '298' => 'Faroe Islands (+298)',
            '679' => 'Fiji (+679)',
            '358' => 'Finland (+358)',
            '33' => 'France (+33)',
            '594' => 'French Guiana (+594)',
            '689' => 'French Polynesia (+689)',
            '241' => 'Gabon (+241)',
            '220' => 'Gambia (+220)',
            '995' => 'Georgia (+995)',
            '49' => 'Germany (+49)',
            '233' => 'Ghana (+233)',
            '350' => 'Gibraltar (+350)',
            '30' => 'Greece (+30)',
            '299' => 'Greenland (+299)',
            '1-473' => 'Grenada (+1-473)',
            '1-671' => 'Guam (+1-671)',
            '502' => 'Guatemala (+502)',
            '224' => 'Guinea (+224)',
            '245' => 'Guinea-Bissau (+245)',
            '592' => 'Guyana (+592)',
            '509' => 'Haiti (+509)',
            '504' => 'Honduras (+504)',
            '852' => 'Hong Kong (+852)',
            '36' => 'Hungary (+36)',
            '354' => 'Iceland (+354)',
            '91' => 'India (+91)',
            '62' => 'Indonesia (+62)',
            '98' => 'Iran (+98)',
            '964' => 'Iraq (+964)',
            '353' => 'Ireland (+353)',
            '39' => 'Italy (+39)',
            '1-876' => 'Jamaica (+1-876)',
            '81' => 'Japan (+81)',
            '962' => 'Jordan (+962)',
            '254' => 'Kenya (+254)',
            '686' => 'Kiribati (+686)',
            '383' => 'Kosovo (+383)',
            '965' => 'Kuwait (+965)',
            '996' => 'Kyrgyzstan (+996)',
            '856' => 'Laos (+856)',
            '371' => 'Latvia (+371)',
            '961' => 'Lebanon (+961)',
            '266' => 'Lesotho (+266)',
            '231' => 'Liberia (+231)',
            '218' => 'Libya (+218)',
            '423' => 'Liechtenstein (+423)',
            '370' => 'Lithuania (+370)',
            '352' => 'Luxembourg (+352)',
            '853' => 'Macau (+853)',
            '389' => 'Macedonia (+389)',
            '261' => 'Madagascar (+261)',
            '265' => 'Malawi (+265)',
            '60' => 'Malaysia (+60)',
            '960' => 'Maldives (+960)',
            '223' => 'Mali (+223)',
            '356' => 'Malta (+356)',
            '692' => 'Marshall Islands (+692)',
            '596' => 'Martinique (+596)',
            '222' => 'Mauritania (+222)',
            '230' => 'Mauritius (+230)',
            '52' => 'Mexico (+52)',
            '691' => 'Micronesia (+691)',
            '373' => 'Moldova (+373)',
            '377' => 'Monaco (+377)',
            '976' => 'Mongolia (+976)',
            '382' => 'Montenegro (+382)',
            '1-664' => 'Montserrat (+1-664)',
            '212' => 'Morocco (+212)',
            '258' => 'Mozambique (+258)',
            '95' => 'Myanmar (+95)',
            '264' => 'Namibia (+264)',
            '674' => 'Nauru (+674)',
            '977' => 'Nepal (+977)',
            '31' => 'Netherlands (+31)',
            '687' => 'New Caledonia (+687)',
            '64' => 'New Zealand (+64)',
            '505' => 'Nicaragua (+505)',
            '227' => 'Niger (+227)',
            '234' => 'Nigeria (+234)',
            '683' => 'Niue (+683)',
            '850' => 'North Korea (+850)',
            '1-670' => 'Northern Mariana Islands (+1-670)',
            '968' => 'Oman (+968)',
            '92' => 'Pakistan (+92)',
            '680' => 'Palau (+680)',
            '970' => 'Palestine (+970)',
            '507' => 'Panama (+507)',
            '675' => 'Papua New Guinea (+675)',
            '595' => 'Paraguay (+595)',
            '51' => 'Peru (+51)',
            '63' => 'Philippines (+63)',
            '48' => 'Poland (+48)',
            '351' => 'Portugal (+351)',
            '1-787' => 'Puerto Rico (+1-787)',
            '974' => 'Qatar (+974)',
            '242' => 'Republic of the Congo (+242)',
            '262' => 'Reunion (+262)',
            '40' => 'Romania (+40)',
            '7' => 'Russia (+7)',
            '250' => 'Rwanda (+250)',
            '290' => 'Saint Helena (+290)',
            '1-869' => 'Saint Kitts and Nevis (+1-869)',
            '1-758' => 'Saint Lucia (+1-758)',
            '590' => 'Saint Martin (+590)',
            '508' => 'Saint Pierre and Miquelon (+508)',
            '1-784' => 'Saint Vincent and the Grenadines (+1-784)',
            '685' => 'Samoa (+685)',
            '378' => 'San Marino (+378)',
            '239' => 'Sao Tome and Principe (+239)',
            '966' => 'Saudi Arabia (+966)',
            '221' => 'Senegal (+221)',
            '381' => 'Serbia (+381)',
            '248' => 'Seychelles (+248)',
            '232' => 'Sierra Leone (+232)',
            '65' => 'Singapore (+65)',
            '421' => 'Slovakia (+421)',
            '386' => 'Slovenia (+386)',
            '677' => 'Solomon Islands (+677)',
            '252' => 'Somalia (+252)',
            '27' => 'South Africa (+27)',
            '82' => 'South Korea (+82)',
            '211' => 'South Sudan (+211)',
            '34' => 'Spain (+34)',
            '94' => 'Sri Lanka (+94)',
            '249' => 'Sudan (+249)',
            '597' => 'Suriname (+597)',
            '47' => 'Svalbard and Jan Mayen (+47)',
            '268' => 'Swaziland (+268)',
            '46' => 'Sweden (+46)',
            '41' => 'Switzerland (+41)',
            '963' => 'Syria (+963)',
            '886' => 'Taiwan (+886)',
            '992' => 'Tajikistan (+992)',
            '255' => 'Tanzania (+255)',
            '66' => 'Thailand (+66)',
            '228' => 'Togo (+228)',
            '690' => 'Tokelau (+690)',
            '676' => 'Tonga (+676)',
            '1-868' => 'Trinidad and Tobago (+1-868)',
            '216' => 'Tunisia (+216)',
            '90' => 'Turkey (+90)',
            '993' => 'Turkmenistan (+993)',
            '1-649' => 'Turks and Caicos Islands (+1-649)',
            '688' => 'Tuvalu (+688)',
            '256' => 'Uganda (+256)',
            '380' => 'Ukraine (+380)',
            '971' => 'United Arab Emirates (+971)',
            '44' => 'United Kingdom (+44)',
            '1' => 'United States (+1)',
            '598' => 'Uruguay (+598)',
            '998' => 'Uzbekistan (+998)',
            '678' => 'Vanuatu (+678)',
            '58' => 'Venezuela (+58)',
            '84' => 'Vietnam (+84)',
            '1-284' => 'Virgin Islands (British) (+1-284)',
            '1-340' => 'Virgin Islands (US) (+1-340)',
            '681' => 'Wallis and Futuna (+681)',
            '967' => 'Yemen (+967)',
            '260' => 'Zambia (+260)',
            '263' => 'Zimbabwe (+263)',
        ];
}

// get auth user from web guard
function authUser(): Authenticatable|User|null
{
    return auth('web')->user();
}

// convert json collection to array
function collectionToArray($collection): array
{
    return $collection ? $collection->response()->getData(true) : [];
}

function normalizeArabicSearch($text)
{
    $search = ['آ', 'أ', 'إ', 'ة', 'ى'];
    $replace = ['ا', 'ا', 'ا', 'ه', 'ي'];

    return str_replace($search, $replace, $text);
}

function normalizeArabicSearchQuery($column)
{
    return DB::raw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE($column, 'آ', 'ا'), 'أ', 'ا'), 'إ', 'ا'), 'ة', 'ه'), 'ى', 'ي')");
}

function getPriceAfter($commission, $price_before = 0): float
{
    $vat = env('VAT_RATE_SA', 15);

    $commissionRateBefore = $commission / 100;
    $commissionRate = 1 - $commissionRateBefore;
    $price_with_commission = $price_before / $commissionRate;
    $vat = $price_with_commission * ($vat / 100);
    return round($price_with_commission + $vat, 2);
}

function hasDataChanged(array $oldData, array $newData, array $excludedKeys = ['updated_at']): bool
{
    foreach ($excludedKeys as $key) {
        unset($newData[$key]);
        unset($oldData[$key]);
    }
    return json_encode($oldData) !== json_encode($newData);
}

function currencyConvert($amount): string
{
    // get currency session
    $currency = session('currency');

    if ($currency == null || strtoupper($currency) == "SAR") {
        return $amount . ' ' . __($currency);
    } else {
        $rate = Configuration::get($currency);
        return round($amount * $rate, 2) . ' ' . __($currency);
    }
}

function isVideo($path)
{
    $videoExtensions = ['mp4', 'webm', 'ogg', 'avi', 'mov', 'mkv', 'flv'];
    $ext = strtolower(pathinfo(parse_url($path, PHP_URL_PATH), PATHINFO_EXTENSION));
    return in_array($ext, $videoExtensions);
}

function getVideoPathFromUrl(string $url): string
{
    return parse_url($url, PHP_URL_PATH);
}

if (!function_exists('getCategoryIcon')) {
    function getCategoryIcon($category) {
        $icons = [
            'Cooking Experience' => 'cooking',
            'Desert and Camels' => 'desert',
            'Farm Tour' => 'farm',
            'Heritage' => 'ramdan',
            'Craft & Art' => 'art',
            // Arabic translations
            'تجربة طهي' => 'cooking',
            'صحراء و جمال' => 'desert',
            'جولة في المزرعة' => 'farm',
            'تراث' => 'ramdan',
            'حرف وفن' => 'art'
        ];

        return asset('images/' . ($icons[$category] ?? 'language') . '.svg');
    }
}

function validateGoogleRecaptcha(?string $recaptcha, string $action): bool
{
    if (env('RECAPTCHAV3_ENABLED') == "true") {
        $score = RecaptchaV3::verify($recaptcha, $action);
        return $score >= (float)env('RECAPTCHAV3_THRESHOLD', 0.7);
    }
    return true;
}


    function getLocalizedTimeSlot($locale, $timeSlot)
    {
        if (!$timeSlot) {
            return null;
        }

        $times = explode(' - ', $timeSlot);

        if (count($times) !== 2) {
            return $timeSlot;
        }
        
        $localizedTimes = [];
        
        foreach ($times as $time) {
            try {
                $carbonTime = Carbon::createFromFormat('g:i A', trim($time));
                
                if ($locale === 'ar') {
                    $hour = $carbonTime->format('g');
                    $minute = $carbonTime->format('i');
                    $ampm = $carbonTime->format('A') === 'AM' ? 'ص' : 'م';
                    $localizedTimes[] = "{$hour}:{$minute} {$ampm}";
                } else {
                    $localizedTimes[] = $carbonTime->format('g:i A');
                }
                
            } catch (Exception $e) {
                $localizedTimes[] = trim($time);
            }
        }
        
        return implode(' - ', $localizedTimes);
    }