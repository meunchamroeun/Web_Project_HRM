@extends('layouts.app')

@section('content')
<style>
    body {
        min-height: 100vh;
        background: #ecf0f5;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-box {
        width: 360px;
        margin: 7% auto;
    }
    .card {
        border-radius: 0.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border-top: 3px solid #007bff;
    }
    .login-logo {
        font-size: 2.1rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 0.5rem;
    }
    .login-logo span {
        color: #007bff;
    }
    .login-card-body {
        padding: 2rem;
    }
    .input-group-text {
        background: #f4f6f9;
        border: none;
    }
    .btn-primary {
        background: #007bff;
        border: none;
    }
    .btn-primary:hover {
        background: #0056b3;
    }
    .social-btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    .btn-facebook {
        background: #3b5998;
        color: #fff;
    }
    .btn-google {
        background: #dd4b39;
        color: #fff;
    }
    .auth-links {
        margin-top: 1rem;
        text-align: center;
    }
    .auth-links a {
        display: block;
        color: #007bff;
        margin-bottom: 0.25rem;
        text-decoration: none;
    }
    .auth-links a:hover {
        text-decoration: underline;
    }
</style>
<div class="login-box">
    <div class="login-logo">
        <b>Admin</b><span>LTE</span>
    </div>
    <div class="card">
        <div class="login-card-body">
            <p class="login-box-msg">Sign in to start your session</p>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('login') }}" autocomplete="off">
                @csrf
                <div class="input-group mb-3">
                    <input type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus placeholder="Email">
                    <div class="input-group-text"><i class="fas fa-envelope"></i></div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" class="form-control" name="password" required placeholder="Password">
                    <div class="input-group-text"><i class="fas fa-lock"></i></div>
                </div>
                <div class="row mb-3">
                    <div class="col-8">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Remember Me</label>
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block w-100">Sign In</button>
                    </div>
                </div>
            </form>
            <button class="btn btn-facebook social-btn"><i class="fab fa-facebook mr-2"></i>Sign in using Facebook</button>
            <button class="btn btn-google social-btn"><i class="fab fa-google-plus-g mr-2"></i>Sign in using Google+</button>
            <div class="auth-links">
                <a href="#">I forgot my password</a>
                <a href="{{ route('register') }}">Register a new membership</a>
            </div>
        </div>
    </div>
</div>
<!-- FontAwesome CDN for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection
