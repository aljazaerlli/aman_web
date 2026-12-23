@extends('admin.layouts.master')

@section('content')
<div class="page-header">
                            <div class="row align-items-end">
                                <div class="col-lg-8">
                                    <div class="page-header-title">
                                        <i class="ik ik-edit bg-blue"></i>
                                        <div class="d-inline">
                                            <h5>Experts</h5>
                                            <span>Edit Experts</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <nav class="breadcrumb-container" aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item">
                                                <a href="../index.html"><i class="ik ik-home"></i></a>
                                            </li>
                                            <li class="breadcrumb-item"><a href="#">expert</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">edit experts</li>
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
                                        <h3>Expert Add Form</h3>
                                    </div>
                                    <div class="card-body">
                                        <form class="forms-sample" enctype="multipart/form-data" method="post" action="{{route('Expert.update',[$experts->id])}}">
                                            @csrf
                                            @method('PUT')
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label for="">Full Name</label>
                                                    <input type="text" class="form-control @error('name') is-invalid @enderror"  placeholder="Name" name="name" value="{{$experts->name}}" >
                                                    @error('name')
                                                     <span class="invalid-feedback" role="alert">
                                                     <strong>{{ $message }}</strong>
                                                    </span>
                                                        @enderror
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="">Email Address</label>
                                                    <input type="email" class="form-control @error('email') is-invalid @enderror"  placeholder="Email" name="email" value="{{$experts->email}}" >
                                                    @error('email')
                                                     <span class="invalid-feedback" role="alert">
                                                     <strong>{{ $message }}</strong>
                                                    </span>
                                                        @enderror
                                                </div>
                                            </div>
                        
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label for="">Password</label>
                                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"  placeholder="Password" value="{{old('password')}}" >
                                                    @error('password')
                                                     <span class="invalid-feedback" role="alert">
                                                     <strong>{{ $message }}</strong>
                                                    </span>
                                                        @enderror
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="">Years of Experience</label>
                                                    <input type="number" name="years_of_experience" class="form-control @error('years_of_experience') is-invalid @enderror"  placeholder="Years of Experience" value="{{$experts->years_of_experience}}">
                                                    @error('years_of_experience')
                                                     <span class="invalid-feedback" role="alert">
                                                     <strong>{{ $message }}</strong>
                                                    </span>
                                                        @enderror
                                                </div>
                                            </div>
                        
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label for="">Education</label>
                                                    <input type="text" class="form-control @error('education') is-invalid @enderror"  name="education" placeholder="Education" value="{{$experts->education}}">
                                                    @error('education')
                                                     <span class="invalid-feedback" role="alert">
                                                     <strong>{{ $message }}</strong>
                                                    </span>
                                                        @enderror
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="">Rate</label>
                                                    <input type="number" class="form-control @error('rate') is-invalid @enderror"  name="rate" placeholder="Rate" value="{{$experts->rate}}">
                                                    @error('rate')
                                                     <span class="invalid-feedback" role="alert">
                                                     <strong>{{ $message }}</strong>
                                                    </span>
                                                        @enderror
                                                </div>
                                            
                                            </div>
                        
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label for="">Specialization</label>
                                                    <input type="text" name="specialization" class="form-control @error('specialization') is-invalid @enderror" placeholder="specialization" value="{{ implode(', ', $experts->specialization) }}">
                                                    @error('specialization')
                                                     <span class="invalid-feedback" role="alert">
                                                     <strong>{{ $message }}</strong>
                                                    </span>
                                                        @enderror
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="">Speaks</label>
                                                    <input type="text" name="speaks" class="form-control @error('speaks') is-invalid @enderror" placeholder="speaks" value="{{$experts->speaks}}">
                                                    @error('speaks')
                                                     <span class="invalid-feedback" role="alert">
                                                     <strong>{{ $message }}</strong>
                                                    </span>
                                                        @enderror
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="">About me</label>
                                                    <input type="text" name="about_me" class="form-control @error('about_me') is-invalid @enderror" placeholder="about_me" value="{{old('about_me')}}">
                                                    @error('about_me')
                                                     <span class="invalid-feedback" role="alert">
                                                     <strong>{{ $message }}</strong>
                                                    </span>
                                                        @enderror
                                                </div>
                                            </div>
                        
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label for="">Image</label>
                                                    <input type="file" name="image" class="form-control-file @error('image') is-invalid @enderror"  value="{{old('image')}}">
                                                    @error('image')
                                                     <span class="invalid-feedback" role="alert">
                                                     <strong>{{ $message }}</strong>
                                                    </span>
                                                        @enderror
                                                </div>

                                               
                                            </div>
                    
                        
                                            <div class="form-row">
                                                <div class="col-md-6">
                                                    <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

</div>

@endsection