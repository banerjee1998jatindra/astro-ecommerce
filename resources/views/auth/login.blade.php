@extends('app')
@section('title','Login')

@section('style')

@endsection

@section('content')
<div class="login-page">
    <div class="login-card">
        <div class="login-header">
            <h2>Welcome Back</h2>
            <p>Please login to your account</p>
        </div>
        <form method="POST" action="{{route('login.submit')}}">
            @csrf
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter email" required>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" value="12345678" required>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-options d-none">
                <label>
                    <input type="checkbox"> Remember me
                </label>
                <a href="#">Forgot Password?</a>
            </div>

            <button type="submit" class="login-btn">Login</button>
        </form>
        <div class="login-footer">
            Don’t have an account?
            <a href="{{route('register')}}">Create Account</a>
        </div>
    </div>
</div>
@endsection

@section('script')
@endsection