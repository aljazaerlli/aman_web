@extends('admin.layouts.master')
@section('content')

<div class="page-header">
    <div class="d-flex align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <i class="ik ik-edit bg-blue"></i>
                <div class="d-inline">
                    <h5>Patients</h5>
                    <span>List of all Patients</span>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <nav class="breadcrumb-container" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="../index.html"><i class="ik ik-home"></i></a>
                    </li>
                    <li class="breadcrumb-item"><a href="#">Patient</a></li>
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
            <h3>Patients Table</h3>
        </div>
        <div class="card-body">
            <table id="data_table" class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th class="nosort"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($patients) > 0)
                    @foreach($patients as $patient)
                    <tr>
                        <td>{{$patient->id}}</td>
                        <td>{{$patient->name}}</td>
                        <td>{{$patient->email}}</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{route('Patient.show',[$patient->id])}}">
                                    <i class="ik ik-trash-2"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <!--Modal view -->
   
                    @endforeach
                    @else
                    <tr>
                        <td colspan="10">No Patients to Display</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection