<?php

namespace App\Http\Controllers;

use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Expert;
use App\Models\Time;
use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Booking;
use App\Mail\AppointmentMail;
use App\Mail\ExpertAppointmentMail;

class FrontendController extends Controller
{
    public function showExpertsList(Request $request)
{
    // Retrieve all experts
    $experts = Expert::all();

    // search functionality 
    if ($request->has('q')) {
        $query = $request->input('q');
        $experts = Expert::where('name', 'like', "%$query%")
            ->orWhere('specialization', 'like', "%$query%")
            ->get();
    }
    

    // Pass the $experts variable to the view
    return view('frontend.Therapists', compact('experts'));
}

    public function show($expertId)
{
    $expert = Expert::find($expertId);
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

// payment starts
    public function store(Request $request){

        $request->validate(['time' => 'required']);

    // Fetch the rate from the Expert table based on the selected expert
    $expert = Expert::find($request->expertId);
    

    if (!$expert) {
        return redirect()->back()->with('error', 'Selected expert not found.');
    }

    $amount = $expert->rate; // Use the rate column from the Expert table

    // Initialize PayPal service
    \Illuminate\Support\Facades\Log::info('Currency Code: ' . config('paypal.currency'));
    $provider = new PayPalClient;
    $provider->setApiCredentials(config('paypal'));
    $payapalToken = $provider->getAccessToken();

    // Set the order details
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
                ],
            ],
        ],
    ]);

    // Include the expert ID in the session for later retrieval
    Session::put('paypal_data', [
        'order' => $order,
    'expert_id' => $expert->id,
    'time' => $request->time,
    'date' => $request->date,
    'appointment_id' => $request->appointmentId,
    'patient_id' => auth()->user()->id, // Include patient ID
    'payment_id' => $order['id'], // Include PayPal order ID as payment_id
    'payment_amount' => $amount, // Include payment amount
    ]);

    // Create the order
  
    // dd($order);
    
    // check if there is  order id

    if(isset($order['id']) && $order['id'] != null)
    {
        foreach($order['links'] as $link) 
        {
            if($link['rel'] == 'approve')
            {
                return redirect()->away($link['href']) ;
            }
        }
    } else
        {
            return redirect()->route('cancel');
        }

    // Save booking details to the database
   
}
public function success(Request $request)
{
    $provider = new PayPalClient;
    $provider->setApiCredentials(config('paypal'));
    $paypalToken = $provider->getAccessToken();
    $order = $provider->capturePaymentOrder($request->token);
    $orderDetails = Session::get('paypal_data');
    $this->handleBookingActions($orderDetails);
    $this->savePayment($orderDetails);
   
  
    return redirect()->back()->with('message', 'Your appointment was booked successfully');
}

public function cancel(Request $request)
{
    Session::forget('paypal_data');
    return redirect()->back()->with('errmessage', 'Your booking was canceled :)');
}





// show expert his booked appointments

public function showExpertAppointments()
{
    // Assuming you are using the 'expert' guard for authentication
    $expertId = auth()->guard('expert')->user()->id;

    // Get the expert's booked appointments with patient information
    $bookings = Booking::where('expert_id', $expertId)
        ->with('patient') // Eager load the patient relationship
        ->get();

    return view('expert.patient_booking', compact('bookings'));
}

///
// Add this function to your controller
protected function handleBookingActions($orderDetails)
{
    // Create Booking
    Booking::create([
        'patient_id' => auth()->user()->id,
        'expert_id' => $orderDetails['expert_id'],
        'time' => $orderDetails['time'],
        'date' => $orderDetails['date'],
        'appointment_id' => $orderDetails['appointment_id'],
    ]);

    // Update the status in the Time table
    Time::where('appointment_id', $orderDetails['appointment_id'])
        ->where('time', $orderDetails['time'])
        ->update(['status' => 1]);

    // Send email notification
    $expertName = Expert::find($orderDetails['expert_id'])->name; // Use the property directly
    $mailData = [
        'name' => auth()->user()->name,
        'time' => $orderDetails['time'],
        'date' => $orderDetails['date'],
        'expertName' => $expertName
    ];

    try {
        // Send email notification to the user
        Mail::to(auth()->user()->email)->send(new AppointmentMail($mailData));

        // Send email notification to the expert
        $expertEmail = Expert::find($orderDetails['expert_id'])->email;
        Mail::to($expertEmail)->send(new ExpertAppointmentMail($mailData));
    } catch (\Exception $e) {
        // Handle the exception, log it, or perform any necessary action
    }

    // Clear the session data
    Session::forget('paypal_data');
}

protected function savePayment($orderDetails)
{
    try {
        // Save payment details to the payments table
        Payment::create([
            'patient_id' => auth()->user()->id,
            'expert_id' => $orderDetails['expert_id'],
            'booking_id' => $orderDetails['appointment_id'],
            'payment_id' => $orderDetails['payment_id'],
            'amount' => $orderDetails['payment_amount'],
            'payment_date' => now(),
            'payment_status' => 'success',
        ]);
    } catch (\Exception $e) {
        // Log the error
        \Illuminate\Support\Facades\Log::error('Payment failed to save: ' . $e->getMessage());

        // You can also throw the exception if needed
        // throw $e;
    }
}


}

