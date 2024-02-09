@extends('auth.Layout')
@section('title', 'Sign Up')
@section('cssfile')
    <link rel="stylesheet" href="\css1\auth\signup.css">
@endsection
@section('content')
    <div class="wrapper">
        <form action="{{ route('signup.post') }}" method="POST">
            @csrf
            <h1>Sign up</h1>
            <div class="input-box">
                <input id="name" name="name"  value="{{ old('name') }}" placeholder="Name" type="text" />
                @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
            </div>
           
            <div class="input-box">
                <input id="email" name="email" value="{{ old('email') }}" placeholder="Email" type="text" />
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="input-box">
                <input id="password" name="password" value="{{ old('password') }}" placeholder="Password" type="password" />
                @error('password')
                <div class="text-danger">{{ $message }}</div>
            @enderror
            </div>
            <div class="input-box">
                <input id="repeat_password"  name="password_confirmation" value="{{ old('password_confirmation') }}" placeholder="Repeat password" type="password"/>
                @error('password_confirmation')
                <div class="text-danger">{{ $message }}</div>
            @enderror
            </div> 
            <br>
            <button type="submit" class="btn">Sign up</button>
        </form>
    </div>
    <!-- aman logo -->
    <div class="logo-footer">
        <img src="\picture\logo.png" alt="footer logo">
    </div>
@endsection
