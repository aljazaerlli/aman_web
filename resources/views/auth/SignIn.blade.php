@extends('auth.Layout')
@section('title', 'Sign In')
@section('cssfile')
    <link rel="stylesheet" href="\css1\auth\signin.css">
@endsection
@section('content')
    <div class="wrapper">
        <form action="{{ route('signin.post') }}" method="post">
            @csrf
            <h1>Welcome back!👋</h1>
            <p>Use your login information to attend your session or book a new one.</p>
            <div class="input-box">
                <input id="email" name="email" placeholder="Email" type="text">
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="input-box">
                <input id="password" name="password" placeholder="Password" type="password">
                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" name="login" class="btn">Sign in</button>
            <div class="line"></div>
            <div class="overlay">
                <a href="#" aria-label="Login with Facebook">
                    <i class="fa fa-facebook" aria-hidden="true"></i>
                </a>
                <a href="{{route('google-auth')}}" aria-label="Login with Google">
                    <i class="fa fa-google" aria-hidden="true"></i>
                </a>
            </div>
            <div class="forget-password">
                <a href="#">Forgot Password?</a>
            </div>
            <div class="register-link">
                <p>Don't have an account ? <a href="/Auth/SignUp">Sign up</a></p>
            </div>
        </form>
    </div>
    <!-- aman logo -->
    <div class="logo-footer">
        <img src="\picture\logo.png" alt="footer logo">
    </div>
@endsection
