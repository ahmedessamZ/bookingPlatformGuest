<?php

namespace App\Filters;

use App\Enum\BookingStatus;
use Illuminate\Database\Eloquent\Builder;

class BookingFilters extends Filters
{
    const CURRENT = 1;
    const HISTORY = 2;

    /**
     * Registered filters to operate upon.
     *
     * @var array
     */
    protected array $filters = [
        'filter', 'search', 'status'
    ];

    /**
     * Filter the query name.
     *
     * @return Builder
     */
    protected function search(): Builder
    {
        return $this->builder->whereHas('experience', function ($query){
            $query->where(function ($query){
                $query->where('title_ar', 'LIKE', '%' . $this->request->search . '%')
                    ->orWhere('title_en', 'LIKE', '%' . $this->request->search . '%');
            });
        });
    }

    /**
     * Filter the query name.
     *
     * @return Builder
     */
    protected function filter(): Builder
    {

        return $this->builder
            ->when(isset($this->request->filter['type']), function ($query) {

                $query->when($this->request->filter['type'] == self::CURRENT, function ($query){
                    $query->whereIn('status', BookingStatus::mappingCurrentBookingStatus());
                });

                $query->when($this->request->filter['type'] == self::HISTORY, function ($query){
                    $query->whereIn('status', BookingStatus::mappingPastBookingStatus());
                });

            });
    }

    /**
     * Filter the query name.
     *
     * @return Builder
     */
    protected function status(): Builder
    {
        return $this->builder
            ->when(isset($this->request->status), function ($query) {
                $query->where('status', $this->request->status);
            });
    }

}
