<?php

namespace App\Models;

use App\Enum\UserActivation;
use App\Enum\UserMediaType;
use App\Enum\UserType;
use App\Traits\MediaConversions;
use App\Traits\UploadMedia;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Sanctum\Sanctum;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Class User
 *
 * @property string $preferred_language
 */
class User extends Authenticatable  implements AuthenticatableContract, AuthorizableContract, CanResetPasswordContract, HasMedia
{
    use  HasFactory, HasApiTokens, HasUuids, Notifiable, Authorizable, CanResetPassword, MustVerifyEmail, SoftDeletes;

    use InteractsWithMedia, MediaConversions, UploadMedia {
        MediaConversions::registerMediaConversions insteadof InteractsWithMedia;
    }

    protected $fillable = [
        "first_name",
        "last_name",
        "phone",
        "email",
        'password',
        'activation',
        'social_id',
        'social_type',
        'type',
        'password_reset_code',
        'temp_email_code',
        'temp_phone_code',
        'city_id',
        'area_id',
        'gender',
        'birth_date',
        'email_otp_code',
        'language',
        'about_you',
        'about_you_ar',
        'email_verified_at',
        'phone_verified_at',
        'picture',
        'c_code',
        'country_id',
        'preferred_language',
        'enable_notifications',
        'card_token_name',
        'language',
        "temp_phone"
    ];

    protected $table = 'users';

    protected $hidden = [
        'password',
        'social_id',
        'social_type',
        'temp_email_code',
        'temp_phone_code',
        'email_otp_code'
    ];

    protected $casts = [
        'enable_notifications' => 'boolean',
        'type' => 'integer',
    ];

    protected $appends = [
        'full_name',
        'profile_picture'
    ];

    protected $guarded = ['access_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function hostLanguage()
    {
        return $this->hasOne(HostLanguage::class, 'user_id');
    }

    public function hostLanguages()
    {
        return $this->hasMany(HostLanguage::class, 'user_id');
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function tokens()
    {
        return $this->morphMany(Sanctum::$personalAccessTokenModel, 'tokenable', "tokenable_type", "tokenable_id");
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, "notifiable_id", "id")->orderBy("created_at", "desc");
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class)->withDefault([
            'id' => '0',
            'name_en' => 'Area Not Found',
            'name_ar' => 'المنطقة غير موجودة'
        ]);
    }

    public function favourites()
    {
        return $this->belongsToMany(Experience::class, 'favourables', 'user_id', 'experience_id')->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(Rate::class, 'user_id');
    }

    public function setPasswordAttribute(?string $password)
    {
        if (!empty($password))
            $this->attributes['password'] = bcrypt($password);
    }

    public function setProfilePicture(?string $image)
    {
        if (empty($image)) {
            return;
        }
        $this->media()->delete();
        $this->addAttachment($image, UserMediaType::PROFILE_PICTURE->value);
    }

    public function getProfilePictureAttribute()
    {
        return $this->getFirstMedia(UserMediaType::PROFILE_PICTURE->value);
    }

    public function getProfilePictureHostAttribute()
    {
        return $this->getFirstMedia(UserMediaType::PROFILE_PICTURE->value);
    }

    public function getImageAttribute()
    {
        return $this->getMedia(UserMediaType::PROFILE_PICTURE->value);
    }

    public function setPhoneAttribute(?string $phone)
    {
        if (!empty($phone)) {
            $phone = trim($phone);
            $phone = str_replace('+', '', $phone);
            $phone = str_replace(' ', '', $phone);

            $this->attributes['phone'] = $phone;
        }
    }

    public function getActivationStatusAttribute()
    {
        /*
        * if activation status is bigger than 1000 means that the user has an activation code and
        * need to submit it to activate his account, else the account is active, suspended, need to
        * complete profile , waiting approval or etc...
        */
        return (int)($this->activation > 1000 ? UserActivation::PENDING->value : $this->activation);
    }

    public function getHasPasswordAttribute()
    {
        return !empty($this->password);
    }

    public function scopeActive($query)
    {
        $query->where('activation', 1);
    }

    public function scopeUser($query)
    {
        return $query->where('type', UserType::USER->value);
    }

    public function scopeProvider($query)
    {
        return $query->where('type', UserType::HOST->value);
    }

    /**
     * routing mail notification
     *
     * @return mixed
     */
    public function routeNotificationForMail()
    {
        return $this->email;
    }

    public function verificationTokens()
    {
        return $this->hasMany(UserVerification::class, 'user_id');
    }

    public function notificationTokens()
    {
        return $this->hasMany(NotificationToken::class, 'user_id');
    }

    public function viewedExperiences(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'experience_views')->withTimestamps();
    }

    public function userIsCompleteProfile(): bool
    {
        if ($this->isHost()) {
            return true;
        }
        return !empty($this->phone) && !empty($this->c_code) && !empty($this->first_name) && !empty($this->last_name) && !empty($this->email);
    }

    public function userIsRegisteredBySocial(): bool
    {
        return !empty($this->social_id) && !empty($this->social_type);
    }

    public function isUser()
    {
        return $this->type == UserType::USER->value;
    }

    public function isHost()
    {
        return $this->type == UserType::HOST->value;
    }

    public function isCompany()
    {
        return $this->type == UserType::COMPANY->value;
    }

    public function getTokenName()
    {
        return $this->card_token_name ?? null;
    }

    public function bankInformation()
    {
        return $this->hasOne(BankInformation::class, 'user_id', 'id');
    }

    public function isCompleteProfileUser(): bool
    {
        // return !$this->country_id || !$this->gender || !$this->first_name || !$this->last_name || !$this->email || !$this->phone;
        return false;
    }
}
