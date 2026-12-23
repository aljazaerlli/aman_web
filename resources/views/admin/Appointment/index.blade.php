@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <div class="row align-items-end">
        <div class="col-lg-8">
           

            <div class="page-header-title">
                <i class="ik ik-command bg-blue"></i>
                <div class="d-inline">
                    <h5>Experts</h5>
                    <span>appoinment time</span>
                    
                </div>
            </div>
        </div>
    <div class="col-lg-4">
        <nav class="breadcrumb-container" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="../index.html"><i class="ik ik-home"></i></a>
                </li>
                <li class="breadcrumb-item"><a href="#">Expert</a></li>
                <li class="breadcrumb-item active" aria-current="page">Appointment</li>
            </ol>
        </nav>
    </div>
    </div>
</div>

<div class="container">
         @if(Session::has('message'))
            <div class="alert bg-success alert-success text-white" role="alert">
                {{Session::get('message')}}
            </div>
        @endif
        @if(Session::has('errmessage'))
            <div class="alert bg-danger alert-success text-white" role="alert">
                {{Session::get('errmessage')}}
            </div>
        @endif
        @foreach($errors->all() as $error)
            <div class="alert alert-danger">
                {{$error}}
                
            </div>
                
        @endforeach
    
        
    <form action="{{route('Appointment.check')}}" method="post">@csrf
 
    <div class="card">
        <div class="card-header">
            Choose date
            <br>
            @if(isset($date))
                Your timetable for: 
                {{$date}}
            @endif

        </div>
        <div class="card-body">
         <input type="text" class="form-control datetimepicker-input" id="datepicker" data-toggle="datetimepicker" data-target="#datepicker" name="date">
         <br>
         <button type="submit" class="btn btn-primary">check</button>
        </div>
    </div>
    </form>
    @if(Route::is('Appointment.check'))
   <form action="{{route('update')}}" method="post">@csrf
    <input type="hidden" name="appoinmentId" value="{{$appointmentId}}">
    @include('admin.Appointment._time_slots', [
        'selected' => $times->where('status', 0)->pluck('time')->map(fn ($t) => \App\Models\Time::normalize($t))->filter()->values()->all(),
        'booked'   => $times->where('status', '!=', 0)->pluck('time')->map(fn ($t) => \App\Models\Time::normalize($t))->filter()->values()->all(),
    ])
    <p class="text-muted" id="booked-note">Booked times are locked so patients keep their sessions.</p>
    <div class="card">
        <div class="card-body">
            <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
    </div>

</div>
</form>             
@else
<h3>Your appoinment time list: {{$myappointments->count()}}</h3>
<table class="table table-striped">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Creator</th>
              <th scope="col">Date</th>
              <th scope="col">View/Update</th>
            </tr>
          </thead>
          <tbody>

            @foreach($myappointments as $appoinment)
            <tr>
            
              <th scope="row"></th>
              <td>{{$appoinment->expert->name}}</td>
              <td>{{$appoinment->date}}</td>
              <td>
                    <form action="{{route('Appointment.check')}}" method="post">@csrf
                        <input type="hidden" name="date" value="{{$appoinment->date}}">
                    <button type="submit" class="btn btn-primary">View/Update</button>


                    </form>


              </td>
            </tr>
            @endforeach
          </tbody>
        </table>



@endif
<style type="text/css">
    input[type="checkbox"]{
        zoom:1.1;
   
    }
    body{
        font-size: 18px;
    }
</style>



@endsection