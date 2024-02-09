<?php

namespace App\Console\Commands;
use Illuminate\Console\Scheduling\Schedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Mail\AppointmentReminderMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Console\Command;

class SendAppointmentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-appointment-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email reminders for upcoming appointments.';


    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for upcoming appointments...');

        $bookings = Booking::whereNull('reminder_sent_at')
            ->get();
        
        $this->info('Found ' . count($bookings) . ' upcoming appointments.');
        
        foreach ($bookings as $booking) {
            $this->info('Sending reminder email for Appointment ID: ' . $booking->id);
        
            // Calculate the time difference in hours
            $timeDifference = now()->diffInHours($booking->date);
        
            // Send reminder email 23 hours before the appointment
            if ($timeDifference <= 23) {
                Mail::to($booking->patient->email)->send(new AppointmentReminderMail($booking));
                $booking->update(['reminder_sent_at' => now()]);
        
                $this->info('Reminder sent successfully for Appointment ID: ' . $booking->id);
            } else {
                $this->info('Skipping Appointment ID: ' . $booking->id . ' - Not within 23 hours.');
            }
        }
        
        $this->info('Reminders check completed.');
    
    }
}
