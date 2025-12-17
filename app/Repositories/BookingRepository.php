<?php


namespace App\Repositories;

use App\Enum\BookingStatus;
use App\Enum\BookingStatusEnum;
use App\Enum\FeedbackQuestionsTypes;
use App\Models\Booking;
use App\Models\FeedbackQuestion;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingRepository extends Repository implements BookingRepositoryInterface
{
    public function __construct(Booking $model)
    {
        parent::__construct($model);
    }

    public function getBookingApproved($bookingId)
    {
        return $this->getModel()->where('status', 'accepted')->where('id', $bookingId)->first();
    }

    public function get_bookings($request)
    {
        $bookings = $this->getModel()->with(['user', 'experience' => function ($query) use ($request) {
            $query->findOrFail($request->id);
        }])->orderBy('bookings.created_at', 'DESC')->get();

        return $bookings;
    }

    public function get_user_bookings()
    {
        $bookings = Booking::with(['user', 'experience'])
            ->orderBy('bookings.created_at', 'DESC')
            ->where('user_id', auth('user')->user()->id)
            ->get();

        return $bookings;
    }

    public function findWithRate($userId, $id)
    {
        return $this->getModel()->with(["experience" => function ($query) {
            $query->select("*")->rate();
        }])->where("id", $id)->where("user_id", $userId)->first();
    }

    public function findWithRateByHostId($hostId, $id)
    {
        return $this->getModel()
            ->with(["user", "bookingDates", "experience" => function ($query) {
                $query->select("*")->rate();
            }])
            ->whereHas("experience", function ($query) use ($hostId) {
                $query->where("user_id", $hostId);
            })
            ->where("id", $id)
            ->where("status", "!=", BookingStatus::NEW->value)
            ->first();
    }

    public function getUserBookingHistory($user_id, $filters)
    {
        $bookings = Booking::with(['bookingDates', 'user', 'experience'])
            ->orderBy('bookings.created_at', 'DESC')
            ->where('user_id', $user_id)
            ->filter($filters)
//            ->where("status", "!=", BookingStatus::NEW->value)
            ->paginate(self::PAGINATION_LIMIT);

        return $bookings;
    }

    public function getHostBookingList($hostId, $filters)
    {
        return Booking::with(['experience.city', 'dates'])
                    ->orderBy('bookings.created_at','DESC')
                    ->whereHas("experience", fn ($query) => $query->where("user_id", $hostId))
                    ->whereHas("user")
                    ->filter($filters)
                    ->where("status", "!=", BookingStatus::NEW->value)
                    ->paginate(self::PAGINATION_LIMIT);
    }

    public function checkUserBookingExists($user_id, $booking_id)
    {
        return Booking::where('id', $booking_id)
            ->where('user_id', $user_id)
            ->first();
    }

    public function getBookingByRef($ref)
    {
        return Booking::where("booking_ref", $ref)->orderBy("created_at", "DESC")->first();
    }

    /**
     * Base query for booking dates
     */
    protected function getBookingDatesBaseQuery($experienceId)
    {
        return DB::table('booking_dates')
            ->join('bookings', 'bookings.id', '=', 'booking_dates.booking_id')
            ->where('bookings.experience_id', $experienceId)
            ->whereIn('bookings.status', [
                BookingStatus::PENDING->value, 
                BookingStatus::ACCEPTED->value, 
                BookingStatus::PAID->value, 
                BookingStatus::NEW->value
            ])
            ->whereNull('bookings.deleted_at');
    }

    /**
     * Get the sum of guests expression for SQL queries
     */
    protected function getGuestsSumExpression()
    {
        return 'IFNULL(bookings.many_gentlemen, 0) + IFNULL(bookings.many_ladies, 0) + IFNULL(bookings.many_children, 0)';
    }

    public function getBookedDates($experienceId, $startDate, $endDate, $isGroupBookingEnabled = false, $maxGuests = null)
    {
        $query = $this->getBookingDatesBaseQuery($experienceId)
            ->whereBetween('booking_dates.booking_date', [$startDate, $endDate]);
        
        if (!$isGroupBookingEnabled) {
            return $query->distinct()
                ->pluck('booking_dates.booking_date')
                ->toArray();
        }
        
        return $query->select('booking_dates.booking_date')
            ->addSelect(DB::raw('SUM(' . $this->getGuestsSumExpression() . ') as total_guests'))
            ->groupBy('booking_dates.booking_date')
            ->having('total_guests', '>=', $maxGuests)
            ->pluck('booking_dates.booking_date')
            ->toArray();
    }

    public function getHostBookingStatistics($user_id)
    {
        // Get default rating question ID once to reuse
        $defaultRatingQuestion = FeedbackQuestion::query()
            ->where('is_default', true)
            ->where('type', FeedbackQuestionsTypes::STARS)
            ->orderBy('sort')
            ->value('id');

        // Get total reviews
        $totalReviews = Booking::query()
            ->join('experiences', 'bookings.experience_id', '=', 'experiences.id')
            ->leftJoin('feedback_answers', function ($join) use ($defaultRatingQuestion) {
                $join->on('bookings.id', '=', 'feedback_answers.booking_id')
                    ->where('feedback_answers.question_id', '=', $defaultRatingQuestion);
            })
            ->where('bookings.status', BookingStatusEnum::COMPLETED->value)
            ->where('experiences.user_id', $user_id)
            ->whereNotNull('feedback_answers.id')
            ->distinct('bookings.id')
            ->count('bookings.id');

        // Get average rating
        $averageRating = Booking::query()
            ->join('experiences', 'bookings.experience_id', '=', 'experiences.id')
            ->join('feedback_answers', function ($join) use ($defaultRatingQuestion) {
                $join->on('bookings.id', '=', 'feedback_answers.booking_id')
                    ->where('feedback_answers.question_id', '=', $defaultRatingQuestion);
            })
            ->where('bookings.status', BookingStatusEnum::COMPLETED->value)
            ->where('experiences.user_id', $user_id)
            ->avg(DB::raw('feedback_answers.answer'));

        // Get total guests
        $bookingsCount = Booking::query()
            ->join('experiences', 'bookings.experience_id', '=', 'experiences.id')
            ->where('bookings.status', BookingStatusEnum::COMPLETED->value)
            ->where('experiences.user_id', $user_id)
            ->count();

        // Get total revenue
        $totalRevenue = Booking::query()
            ->join('experiences', 'bookings.experience_id', '=', 'experiences.id')
            ->where('bookings.status', BookingStatusEnum::COMPLETED->value)
            ->where('experiences.user_id', $user_id)
            ->sum('mc_gross');


        return [
            'total_reviews' => $totalReviews,
            'average_rating' => $averageRating ?? 0,
            'bookings_count' => $bookingsCount,
            'total_revenue' => round($totalRevenue, 2),
        ];
    }

    public function getHostPendingBookings(?string $user_id, $limit)
    {
        $baseQuery = Booking::query()
            ->whereIn('status', BookingStatus::hostMappingPendingBookingStatus())
            ->whereHas('experience', function ($query) use($user_id){
                $query->where('experiences.user_id', $user_id);
            })
            ->orderBy('bookings.created_at','DESC')
            ->limit($limit)
            ->get();
        return $baseQuery;
    }

    public function approve(?string $booking_id, string $user_id)
    {
        $booking = Booking::query()
            ->where('id', $booking_id)
            ->whereHas('experience', function ($query) use($user_id){
                $query->where('experiences.user_id', $user_id);
            })
            ->first();

        if (!$booking) {
            return false;
        }

        $booking->update(['status' => BookingStatus::ACCEPTED->value, 'accepted_at'=> Carbon::now()]);

        return  $booking;
    }

}
