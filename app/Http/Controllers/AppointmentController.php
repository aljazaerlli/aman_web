<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\StoreAppointmentRequest;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Time;
use App\Models\Expert;
use Ramsey\Uuid\Type\Time as TypeTime;


class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $myappointments = Appointment::latest()->where('expert_id',auth()->user()->id)->get();
        return view('admin.Appointment.index',compact('myappointments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.Appointment.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // ...
       
  
        // Use a Form Request for validation when called directly from routes.
        if ($request instanceof StoreAppointmentRequest) {
            $data = $request->validated();
        } else {
            // fallback validation for other callers
            $data = $request->validate([
                'date' => [
                    'required','date','after_or_equal:today', Rule::unique('appointments')->where(function ($q) {
                        return $q->where('expert_id', auth('expert')->id());
                    })
                ],
                'time' => ['required','array','min:1'],
                'time.*' => ['required','date_format:H:i'],
            ]);
        }

        $expertId = auth('expert')->id() ?? auth()->id();

        $appointment = null;
        DB::transaction(function () use ($data, $expertId, &$appointment) {
            $appointment = Appointment::create([
                'expert_id'=> $expertId,
                'date'=> $data['date']
            ]);

            $timesPayload = array_map(function ($t) {
                return ['time' => $t, 'status' => 0];
            }, array_values(array_unique($data['time'])));

            $appointment->times()->createMany($timesPayload);
        });

        return redirect()->back()->with('message','Appointment created for '.$data['date']);
    
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    public function destroy(string $id)
    {
        //
    }
    public function check(Request $request){
        
        // to check the expert record of apoinments on a specific date !!


        $date = $request->date;
        $appointment = Appointment::where('date',$date)->where('expert_id',auth('expert')->id() ?? auth()->id())->first();

        if(!$appointment){
            return redirect()->to('/Appointment')->with('errmessage','Appointment time not available for this date :)');
        }
        $appointmentId =$appointment->id ;
        $times = Time::where('appointment_id',$appointmentId)->get();
        return view('admin.Appointment.index',compact('times','appointmentId','date')) ;
    }

    public function updateTime(Request $request)
    {
        // Accept both legacy misspelled key and new one
        $appointmentId = $request->input('appointmentId', $request->input('appoinmentId'));

        $validated = $request->validate([
            'time' => ['required','array','min:1'],
            'time.*' => ['required','date_format:H:i'],
        ]);

        // Only the signed-in expert may change their own day.
        $appointment = Appointment::where('id', $appointmentId)
            ->where('expert_id', auth('expert')->id() ?? auth()->id())
            ->firstOrFail();

        DB::transaction(function () use ($appointment, $validated) {
            // Booked times (status 1) are kept, so patients never lose a session.
            $booked = Time::where('appointment_id', $appointment->id)->where('status', '!=', 0)
                ->pluck('time')->map(fn ($t) => Time::normalize($t))->filter()->all();

            // Replace only the open times with the newly ticked ones.
            Time::where('appointment_id', $appointment->id)->where('status', 0)->delete();

            foreach (array_unique($validated['time']) as $t) {
                if (!in_array($t, $booked, true)) {
                    Time::create(['appointment_id' => $appointment->id, 'time' => $t, 'status' => 0]);
                }
            }
        });

        return redirect()->route('Appointment.index')->with('message','Appointment time updated');
    }
}
