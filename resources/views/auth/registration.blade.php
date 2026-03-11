@extends('app')
@section('title','Register')

@section('style')

@endsection

@section('content')

<div class="gtrio">
    <div class="register-wrapper">
        <h2>Create Account</h2>
        <p>Join us to explore astrology & gemstone services</p>

        <form action="{{route('user.store')}}" method="POST">
            @csrf
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" id="full_name" placeholder="Enter your name"  value="{{ old('full_name') }}" required>
                @error('full_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" id="email" placeholder="Enter your email" value="{{ old('email') }}" required>
                 @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Mobile Number</label>
                <input type="tel" name="phone" id="phone" placeholder="Enter mobile number" value="{{ old('phone') }}" required>
                @error('phone')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" id="password" placeholder="Create password" required>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm password" required>
            </div>

            <button type="submit" class="register-btn">Register</button>

            <div class="terms">
                By signing up, you agree to our Terms & Privacy Policy
            </div>

            <div class="login-link">
                Already have an account?
                <a href="{{route('login')}}">Login</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
@endsection