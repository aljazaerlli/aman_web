<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Services\ZoomService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CreateZoomMeetingJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $bookingId;

    public function __construct(int $bookingId)
    {
        $this->bookingId = $bookingId;
    }

    public function handle(ZoomService $zoomService)
    {
        $booking = Booking::find($this->bookingId);
        if (!$booking) {
            return;
        }

        $expert = $booking->expert;
        $expertName = $expert->name ?? 'Expert';
        $topic = 'Therapy Session with ' . $expertName;

        $startTime = $booking->date . 'T' . date('H:i:00', strtotime($booking->time));

        $payload = [
            'topic' => $topic,
            'type' => 2,
            'timezone' => config('app.timezone'),
            'start_time' => $startTime,
            'duration' => 30,
            'settings' => [
                'join_before_host' => true,
                'auto_recording' => 'none',
                'watermark' => true,
                'waiting_room' => true,
            ],
        ];

        $response = $zoomService->createMeeting($payload);

        if (isset($response['data']['join_url'])) {
            $booking->update(['zoom_meeting_link' => $response['data']['join_url']]);
        } elseif (isset($response['join_url'])) {
            $booking->update(['zoom_meeting_link' => $response['join_url']]);
        }
    }
}
