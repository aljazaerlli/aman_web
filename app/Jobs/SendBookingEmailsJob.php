<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Mail\AppointmentMail;
use App\Mail\ExpertAppointmentMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendBookingEmailsJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $bookingId;

    public function __construct(int $bookingId)
    {
        $this->bookingId = $bookingId;
    }

    public function handle()
    {
        $booking = Booking::find($this->bookingId);
        if (!$booking) {
            return;
        }

        $expert = $booking->expert;
        $patient = $booking->patient;

        $mailData = [
            'name' => $patient->name,
            'time' => $booking->time,
            'date' => $booking->date,
            'expertName' => $expert->name ?? 'Expert',
            'joinUrl' => $booking->zoom_meeting_link ?? null,
        ];

        try {
            Mail::to($patient->email)->queue(new AppointmentMail($mailData));
            if ($expert && $expert->email) {
                Mail::to($expert->email)->queue(new ExpertAppointmentMail($mailData));
            }
        } catch (\Exception $e) {
            \Log::error('Failed to queue booking emails: ' . $e->getMessage());
        }
    }
}
