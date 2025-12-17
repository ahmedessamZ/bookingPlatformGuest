<?php

namespace App\Models;

use App\Enum\BookingStatus;
use App\Filters\BookingFilters;
use App\Filters\HostBookingFilters;
use App\Models\Experience;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Faker\Provider\DateTime;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enum\UserType;

class Booking extends Model
{
    use SoftDeletes, HasUuids;

    protected $fillable = [
        'selected_dates', 'many_gentlemen', 'many_ladies', 'many_children', 'user_id','notes',
        'experience_id', 'total_price', 'mc_gross', 'is_rated', 'status', 'rejection_reason',
        'booking_ref', 'booking_type', 'switch_special_booking','special_booking_start_time',
        'special_booking_end_time','cancelled_by',
        'special_booking_end_time', 'reminder_sent', 'auto_cancellation_reminder_sent',"accepted_at",
        "code", "discount", "cancelled_note", 'whatsapp_review_url_sent', 'booked_time_slot', 'payment_link',
        'created_by_admin',
    ];


    public function scopeActive($query)
    {
        $query->where('activation', 'accepted');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function experience()
    {
        return $this->belongsTo(Experience::class, 'experience_id');
    }



    public function dates()
    {
        return $this->hasMany(BookingDate::class, 'booking_id');
    }

    public function date()
    {
        return $this->hasOne(BookingDate::class, 'booking_id');
    }

    public function bookingDates()
    {
        return $this->hasMany(BookingDate::class, 'booking_id');
    }

    public function getFirstDate()
    {
        return $this->dates()->orderBy('booking_date', 'asc')->first()->booking_date;
    }
    public function getLastDate()
    {
        return $this->dates()
            ->orderBy('booking_date', 'desc')
            ->first();
    }

    public function order()
    {
        return $this->hasOne(Order::class, 'booking_id');
    }

    public function can_cancel()
    {
        $earliest = $this->dates()->orderBy('booking_date', 'asc')->first();
        $earliestDate = $earliest->booking_date;

        $now = now();
        $interval = $now->diffInDays($earliestDate);

        return ($interval - 365) >= $this->experience->notice_period_cancellation;
    }

    public function scopeAccepted($query)
    {
        $query->where('status', 'accepted');
    }

    public function getFullDayDates()
    {
        $dates = $this->dates()->orderBy('booking_date', 'asc')->get();

        if ($dates->isEmpty()) {
            return "";
        }

        $earliestDate = $dates->first()->booking_date;
        $latestDate = $dates->last()->booking_date;

        return $earliestDate . " to " . $latestDate;
    }

    public function amenities()
    {
        return $this->hasMany(BookingAmenity::class, 'booking_id');
    }

    public function scopeFilter(Builder $query, BookingFilters|HostBookingFilters $filters): Builder
    {
        return $filters->apply($query);
    }


    public function feedBack(): hasMany
    {
        return $this->hasMany(FeedbackAnswer::class, 'booking_id');
    }

    public function hasReview(): bool
    {
        return $this->feedBack()->whereHas('question', function ($query){
            $query->default();
        })->exists();
    }

    public function isPaid()
    {
        return $this->status == BookingStatus::PAID->value;
    }

    public function amenitiesRelation()
    {
        return $this->belongsToMany(ExperienceAmenities::class, 'booking_amenities', "booking_id",'amenity_id')->withPivot('booked_quantity');
    }

    public function getFormattedDatesAttribute()
    {
        $dates = $this->dates()->orderBy('booking_date', 'asc')->get();

        if ($dates->isEmpty()) {
            return null;
        }

        // If only one date
        if ($dates->count() == 1) {
            $singleDate = Carbon::parse($dates->first()->booking_date);
            return $singleDate->format('d M Y');
        }

        $firstDate = Carbon::parse($dates->first()->booking_date);
        $lastDate = Carbon::parse($dates->last()->booking_date);

        // Different months or years
        if ($firstDate->month != $lastDate->month || $firstDate->year != $lastDate->year) {
            return sprintf(
                "%d %s - %d %s %d",
                $firstDate->day,
                $firstDate->format('M'),
                $lastDate->day,
                $lastDate->format('M'),
                $lastDate->year
            );
        }

        // Same month and year
        return sprintf(
            "%d - %d %s %d",
            $firstDate->day,
            $lastDate->day,
            $firstDate->format('M'),
            $firstDate->year
        );
    }

    public function getSpecialBookingStartTimeAttribute($time)
    {
        return $time ? Carbon::parse($time)->translatedFormat('g:i A') : null;
    }

    public function canPay()
    {
        $userType = auth('api')->user()->type;
        $status = $this->status;

        return match (true) {
            $userType === UserType::COMPANY->value && $status === BookingStatus::ACCEPTED->value => true,
            $userType === UserType::USER->value && $status === BookingStatus::NEW->value => true,
            $userType === UserType::HOST->value && $status === BookingStatus::NEW->value => true,
            default => false,
        };
    }
}
