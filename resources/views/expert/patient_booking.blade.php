@extends('admin.layouts.master')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header"> 

                     Appointment ({{$bookings->count()}})
                 </div>
                

                

                <div class="card-body">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Date</th>
                          <th scope="col">User</th>
                          <th scope="col">Email</th>

                          <th scope="col">Time</th>
                          <th scope="col">Expert</th>
                          <th scope="col">Join session</th>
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
                          <td>{{$booking->expert->name}}</td>
                          <td><a href="{{$booking->zoom_meeting_link}}" class="btn btn-primary">Join session</a></td>

                        </tr>
                        @empty
                        <td>There is no any appointments !</td>
                        @endforelse
                       
                      </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
