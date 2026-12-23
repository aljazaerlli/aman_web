<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Expert;
use App\Models\Time;
use Carbon\Carbon;

use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Booking;
use App\Mail\AppointmentMail;
use App\Mail\ExpertAppointmentMail;
use Jubaer\Zoom\Facades\Zoom;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Services\BookingService;

class FrontendController extends Controller
{
    // Display list of experts
    public function showExpertsList(Request $request)
    {
        $experts = Expert::all();

        if ($request->has('q')) {
            $query = $request->input('q');
            $experts = Expert::where('name', 'like', "%$query%")
                ->orWhere('specialization', 'like', "%$query%")
                ->get();
        }

        return view('frontend.Therapists', compact('experts'));
    }

    // Show details of a specific expert
    public function show($expertId)
    {
        $expert = Expert::findOrFail($expertId);
        $appointments = Appointment::where('expert_id', $expertId)->get();
        
        $times = [];
        $fullyBooked = [];

        foreach ($appointments as $appointment) {
            $date = $appointment->date;
            $appointmentId = $appointment->id;
            $appointmentTimes = Time::where('appointment_id', $appointmentId)
                ->where('status', 0)
                ->get();
            
            $times[$date][$appointmentId] = $appointmentTimes;
            $fullyBooked[$date][$appointmentId] = $appointmentTimes->isEmpty();
        }

        $availableDates = array_keys($times);

        return view('appointment', compact('appointments', 'times', 'fullyBooked', 'expert', 'availableDates', 'expertId'));
    }

    // Store booking details and initiate payment
    public function store(Request $request)
    {
        $request->validate(['time' => 'required']);

        $expert = Expert::find($request->expertId);

        if (!$expert) {
            return redirect()->back()->with('error', 'Selected expert not found.');
        }

        $amount = $expert->rate;

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $payapalToken = $provider->getAccessToken();

        $order = $provider->createOrder([
            'intent' => 'CAPTURE',
            'application_context' => [
                'return_url' => route('success'),
                'cancel_url' => route('cancel')
            ],
            'purchase_units' => [
                [
                    'amount' => [
                        'currency_code' => 'USD',
                        'value' => $amount,
                    ]
                ]
            ]
        ]);

        Session::put('paypal_data', [
            'order' => $order,
            'expert_id' => $expert->id,
            'time' => $request->time,
            'date' => $request->date,
            'appointment_id' => $request->appointmentId,
            'patient_id' => auth()->user()->id,
            'payment_id' => $order['id'],
            'payment_amount' => $amount,
        ]);

        if (isset($order['id']) && $order['id'] != null) {
            foreach ($order['links'] as $link) {
                if ($link['rel'] == 'approve') {
                    return redirect()->away($link['href']);
                }
            }
        } else {
            return redirect()->route('cancel');
        }
    }

    // Process successful payment
    public function success(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();
        $order = $provider->capturePaymentOrder($request->token);
        $orderDetails = Session::get('paypal_data');
        // Create booking (transactional) and dispatch background jobs for Zoom + emails
        $bookingService = new BookingService();
        $booking = $bookingService->createBookingFromOrder($orderDetails);

        $this->savePayment($orderDetails);
       
        return redirect()->back()->with('message', 'Your appointment was booked successfully');
    }

    // Cancel booking process
    public function cancel(Request $request)
    {
        Session::forget('paypal_data');
        return redirect()->back()->with('errmessage', 'Your booking was canceled :)');
    }

    // Show expert's booked appointments
    public function showExpertAppointments()
    {
        $expertId = auth()->guard('expert')->user()->id;

        $bookings = Booking::where('expert_id', $expertId)
            ->with('patient')
            ->get();

        return view('expert.patient_booking', compact('bookings'));
    }

    // Handle booking actions
    protected function handleBookingActions($orderDetails)
    {
        // This method is now handled by BookingService which dispatches background jobs.
        // Left here for backward compatibility if called directly.
        $bookingService = new BookingService();
        $bookingService->createBookingFromOrder($orderDetails);
        Session::forget('paypal_data');
    }

    // Save payment details
    protected function savePayment($orderDetails)
    {
        $latestBooking = Booking::where('appointment_id', $orderDetails['appointment_id'])->latest()->first();

        if ($latestBooking) {
            try {
                Payment::create([
                    'patient_id' => auth()->user()->id,
                    'expert_id' => $orderDetails['expert_id'],
                    'booking_id' => $latestBooking->id,
                    'payment_id' => $orderDetails['payment_id'],
                    'amount' => $orderDetails['payment_amount'],
                    'payment_date' => now(),
                    'payment_status' => 'success',
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Payment failed to save: ' . $e->getMessage());
            }
        } else {
            // Handle the case where no booking is found
            \Illuminate\Support\Facades\Log::error('No booking found for the given appointment ID.');
        }
    }
}