<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Time;
use Illuminate\Support\Facades\DB;
use App\Jobs\CreateZoomMeetingJob;
use App\Jobs\SendBookingEmailsJob;

class BookingService
{
    /**
     * Create a booking from order details, update time status, and dispatch jobs.
     *
     * @param array $orderDetails
     * @return Booking|null
     */
    public function createBookingFromOrder(array $orderDetails): ?Booking
    {
        $booking = null;

        DB::transaction(function () use ($orderDetails, &$booking) {
            $booking = Booking::create([
                'patient_id' => $orderDetails['patient_id'] ?? auth()->id(),
                'expert_id' => $orderDetails['expert_id'],
                'time' => $orderDetails['time'],
                'date' => $orderDetails['date'],
                'appointment_id' => $orderDetails['appointment_id'],
            ]);

            Time::where('appointment_id', $orderDetails['appointment_id'])
                ->where('time', $orderDetails['time'])
                ->update(['status' => 1]);
        });

        if ($booking) {
            // Dispatch jobs: create zoom meeting and send emails
            CreateZoomMeetingJob::dispatch($booking->id);
            SendBookingEmailsJob::dispatch($booking->id);
        }

        return $booking;
    }
}
