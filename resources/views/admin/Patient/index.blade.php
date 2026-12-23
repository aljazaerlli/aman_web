@extends('admin.layouts.master')
@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header"> 

                     Appointment ({{$bookings->count()}})
                 </div>
                <form action="{{route('patient')}}" method="GET">

                 <div class="card-header">
                     Filter:
                     <div class="row">
                     <div class="col-md-10">
                         <input type="text" class="form-control datetimepicker-input" id="datepicker" data-toggle="datetimepicker" data-target="#datepicker" name="date">
                     </div>
                     <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Search</button>
                         
                     </div>
                 </div>
                 
                 </div>
                 </form>

                

                <div class="card-body">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Date</th>
                          <th scope="col">Patient</th>
                          <th scope="col">Email</th>

                          <th scope="col">Time</th>
                          <th scope="col">Expert</th>
                          <th scope="col">Email</th>
                        </tr>
                      </thead>
                      <tbody>
                      @forelse($bookings as $key=>$booking)
                        <tr>
                          <th scope="row">{{$key+1}}</th>
                          <td>{{$booking->date}}</td>
                          <td>{{ optional($booking->patient)->name ?? 'No User Available' }}</td>
                          <td>{{ optional($booking->patient)->email ?? 'No User Available' }}</td>
                          <td>{{$booking->time}}</td>
                          <td>{{ $booking->expert?->name ?? 'N/A' }}</td>
                          <td>{{ $booking->expert?->email ?? 'N/A' }}</td>
                        @empty
                        <td>Sorry There is no any appointments !</td>
                        @endforelse
                       
                      </tbody>
                    </table>
                </div>
  
            </div>
        </div>
    </div>
</div>

@endsection
