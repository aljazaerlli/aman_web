@extends('admin.layouts.master')
@section('content')

<div class="page-header">
    <div class="d-flex align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <i class="ik ik-edit bg-blue"></i>
                <div class="d-inline">
                    <h5>Payments</h5>
                    <span>List of all Payments</span>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <nav class="breadcrumb-container" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="../index.html"><i class="ik ik-home"></i></a>
                    </li>
                    <li class="breadcrumb-item"><a href="#">Payment</a></li>
                    <li class="breadcrumb-item active" aria-current="page">View</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="col-md-12">
    @if(Session::has('message'))
    <div class="alert bg-success alert-success text-white" role="alert">
        {{Session::get('message')}}
    </div>
    @endif
    <div class="card">
        <div class="card-header">
            <h3>Payments Table</h3>
        </div>
        <div class="card-body">
            <table id="data_table" class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient Name</th>
                        <th>Expert Name</th>
                        <th>Booking ID</th>
                        <th>Payment ID</th>
                        <th>Amount</th>
                        <th>Payment Date</th>
                        <th>Payment Status</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($payments) > 0)
                    @foreach($payments as $payment)
                    <tr>
                        <td>{{$payment->id}}</td>
                        <td>{{$payment->booking->patient->name}}</td>
                        <td>{{$payment->booking->expert->name}}</td>
                        <td>{{$payment->booking_id}}</td>
                        <td>{{$payment->payment_id}}</td>
                        <td>{{$payment->amount}}</td>
                        <td>{{$payment->payment_date}}</td>
                        <td>{{$payment->payment_status}}</td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="8">No Payments to Display</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
