@extends('admin.layouts.master')
 @section('content')


 <div class="page-header">
    <div class="d-flex align-items-end">
        <div class="col-lg-8">
            <div class="page-header-title">
                <i class="ik ik-edit bg-blue"></i>
                <div class="d-inline">
                    <h5>experts</h5>
                    <span>List of all Experts</span>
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
                    <li class="breadcrumb-item active" aria-current="page">view</li>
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
                    <h3>Experts table</h3></div>
                <div class="card-body">
                    <table id="data_table" class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th class="nosort">Photo</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Specialties</th>
                                <th>Languages</th>
                                <th>Rate</th>
                                <th>Education</th>
                                <th class="nosort"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                              @if(count($experts) > 0)
                @foreach($experts as $expert)
                    <tr>
                        <td>{{$expert->id}}</td>
                        

                        <td><img src="{{ asset($expert->image) }}" class="table-user-thumb" alt="Expert Image"></td>


                        <td>{{$expert->name}}</td>
                        <td>{{$expert->email}}</td>
                        <td>{{ implode(', ', $expert->specialization) }}</td>
                        <td>{{$expert->speaks}}</td>
                        <td>{{$expert->rate}}</td>
                        <td>{{$expert->education}}</td>
                        <td>
                            <div class="table-actions">
                                <a href="#" data-toggle="modal" data-target="#exampleModal{{$expert->id}}">
                                    
                                    
                                <i class="ik ik-eye"></i></a>
                                <a href="{{route('Expert.edit',[$expert->id])}}" ><i class="ik ik-edit-2"></i></a>
                                <a href="{{route('Expert.show',[$expert->id])}}"><i class="ik ik-trash-2"></i></a>
                            </div>
                        </td>
                    </tr>

                    <!--Modal view -->
                    @include('admin.Expert.modal')

                @endforeach
            @else
                <tr>
                    <td colspan="10">No Experts to Display</td>
                </tr>
            @endif
        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endsection