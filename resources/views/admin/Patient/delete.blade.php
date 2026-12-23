@extends('admin.layouts.master')

@section('content')
<div class="page-header">
                            <div class="row align-items-end">
                                <div class="col-lg-8">
                                    <div class="page-header-title">
                                        <i class="ik ik-edit bg-blue"></i>
                                        <div class="d-inline">
                                            <h5>patietns delete</h5>
                                            <span>welcome admin</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <nav class="breadcrumb-container" aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item">
                                                <a href="../index.html"><i class="ik ik-home"></i></a>
                                            </li>
                                            <li class="breadcrumb-item"><a href="#">patients</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">delete patietns</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-center">
                            <div class="col-md-10">
                            @if(Session::has('message'))
                              <div class="alert bg-success alert-success text-white" role="alert">
                                  {{Session::get('message')}}
                                     </div>
                                         @endif
                                <div class="card">
                                    <div class="card-header">
                                        <h3>Confirm delete</h3>
                                    </div>
                                    <div class="card-body">
                                        <h2>{{$patients->name}}</h2>
                                        <h3>{{$patients->email}}</h3>
                                        <form class="forms-sample"  method="post" action="{{route('Patient.destroy',[$patients->id])}}">

                                            @csrf
                                            @method('DELETE')
                                               
                                            
                                            <div class="card-footer">
                        
                                            
                                                    <button type="submit" class="btn btn-danger mr-2">Confirm</button>
                                                    <a href="{{route('patients')}}" class="btn btn-secondary">Cancel</a>
                                            </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

</div>

@endsection