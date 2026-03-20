<?php

namespace App\Services;

use App\Models\RoomType;
use Carbon\Carbon;

class BookingSearchService
{
    public function search(array $criteria)
    {
        $checkIn = Carbon::parse($criteria['check_in']);
        $checkOut = Carbon::parse($criteria['check_out']);
        $nights = $checkIn->diffInDays($checkOut);
        $guests = $criteria['guests'];

        return RoomType::with(['inventories' => function($query) use ($checkIn, $checkOut) {
            $query->whereBetween('date', [$checkIn, $checkOut->copy()->subDay()]);
        }])
        ->where('max_occupancy', '>=', $guests)
        ->get()
        ->map(function ($roomType) use ($nights, $checkIn) {
            $isAvailable = $this->checkAvailability($roomType, $nights);
            $pricing = $this->calculatePricing($roomType, $nights, $checkIn);

            return [
                'id' => $roomType->id,
                'name' => $roomType->name,
                'status' => $isAvailable ? 'Available' : 'Sold Out',
                'base_nightly' => $roomType->base_price,
                'total_stay_price' => $pricing['total'],
                'applied_discounts' => $pricing['discounts'],
                'breakdown' => $pricing['breakdown'],
                'image_url' => $roomType->random_image,
            ];
        });
    }

    private function checkAvailability($roomType, $nights)
    {
        // Must have inventory records for every single night of the stay
        if ($roomType->inventories->count() < $nights) return false;

        // Check if any night in the range is fully booked
        return !$roomType->inventories->contains(function ($inv) {
            return ($inv->total_inventory - $inv->booked_count) <= 0;
        });
    }

    private function calculatePricing($roomType, $nights, $checkIn)
    {
        $total = $roomType->base_price * $nights;
        $discounts = [];
        $today = Carbon::today();

        // 1. Long Stay Discount (e.g., > 5 nights = 15% off)
        if ($nights >= 5) {
            $reduction = $total * 0.15;
            $total -= $reduction;
            $discounts[] = ['label' => 'Long Stay Discount (15%)', 'value' => $reduction];
        }

        // 2. Last Minute Discount (e.g., booking within 2 days of arrival = 10% off)
        if ($today->diffInDays($checkIn) <= 2) {
            $reduction = $total * 0.10;
            $total -= $reduction;
            $discounts[] = ['label' => 'Last Minute Deal (10%)', 'value' => $reduction];
        }

        return [
            'total' => round($total, 2),
            'discounts' => $discounts,
            'breakdown' => "Based on $nights nights"
        ];
    }
}