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
    .register-box {
        width: 360px;
        margin: 7% auto;
    }
    .card {
        border-radius: 0.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border-top: 3px solid #007bff;
    }
    .register-logo {
        font-size: 2.1rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 0.5rem;
    }
    .register-logo span {
        color: #007bff;
    }
    .register-card-body {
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
<div class="register-box">
    <div class="register-logo">
        <b>Admin</b><span>LTE</span>
    </div>
    <div class="card">
        <div class="register-card-body">
            <p class="login-box-msg">Register a new membership</p>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('register') }}" autocomplete="off">
                @csrf
                <div class="input-group mb-3">
                    <input type="text" class="form-control" name="name" value="{{ old('name') }}" required autofocus placeholder="Full name">
                    <div class="input-group-text"><i class="fas fa-user"></i></div>
                </div>
                <div class="input-group mb-3">
                    <input type="email" class="form-control" name="email" value="{{ old('email') }}" required placeholder="Email">
                    <div class="input-group-text"><i class="fas fa-envelope"></i></div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" class="form-control" name="password" required placeholder="Password">
                    <div class="input-group-text"><i class="fas fa-lock"></i></div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" class="form-control" name="password_confirmation" required placeholder="Retype password">
                    <div class="input-group-text"><i class="fas fa-lock"></i></div>
                </div>
                <div class="row mb-3">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block w-100">Register</button>
                    </div>
                </div>
            </form>
            <div class="auth-links">
                <a href="{{ route('login') }}">I already have a membership</a>
            </div>
        </div>
    </div>
</div>
<!-- FontAwesome CDN for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection

