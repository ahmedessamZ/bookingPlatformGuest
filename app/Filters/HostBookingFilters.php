<?php

namespace App\Filters;

use App\Enum\BookingStatus;
use Illuminate\Database\Eloquent\Builder;

class HostBookingFilters extends Filters
{
    const APPROVED = 2;
    const HISTORY = 3;
    const PENDING = 1;

    /**
     * Registered filters to operate upon.
     *
     * @var array
     */
    protected array $filters = [
        'filter', 'search'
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
            ->when(!empty($this->request->filter['status']), function ($query) {
                $query->where('status', BookingStatus::getStatusName((int)$this->request->filter['status']));
            })
            ->when(isset($this->request->filter['type']), function ($query) {
                $query->when($this->request->filter['type'] == self::PENDING, function ($query){
                    $query->whereIn('status', BookingStatus::hostMappingPendingBookingStatus());
                });
                $query->when($this->request->filter['type'] == self::APPROVED, function ($query){
                    $query->whereIn('status', BookingStatus::hostMappingApprovedBookingStatus());
                });
                $query->when($this->request->filter['type'] == self::HISTORY, function ($query){
                    $query->whereIn('status', BookingStatus::hostMappingPastBookingStatus());
                });
            });
    }

}
