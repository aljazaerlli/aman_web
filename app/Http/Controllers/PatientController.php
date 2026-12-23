<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Check if a specific date is requested
        if ($request->date) {
            // Retrieve bookings for the requested date and order them by the latest
            $bookings = Booking::latest()->where('date', $request->date)->get();
            // Return the view with the bookings data
            return view('admin.patient.index', compact('bookings'));
        }
    
        // If no specific date is requested, retrieve bookings for today's date and order them by the latest
        $bookings = Booking::latest()->where('date', date('Y-m-d'))->get();
        // Return the view with the bookings data
        return view('admin.patient.index', compact('bookings'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function allTimeAppointment()
    {
        $bookings = Booking::paginate(70);
        return view('admin.patient.index',compact('bookings'));
    }
    
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $patients = Patient::find($id);
        return view('admin.Patient.delete', compact('patients'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);

    // Delete associated payments
    $patient->payments()->delete();

    // Delete the patient
    $patient->delete();

    return redirect()->action([PatientController::class, 'patients'])->with('success', 'Patient and associated payments deleted successfully.');
    }
    public function session()
{
    $bookings = auth()->user()->bookings;
    return view('therapy_session', compact('bookings'));
}
public function patients()
{
    $patients = Patient::get();
    return view('admin.Patient.view', compact('patients'));
}
}
