@extends('auth/layout')

@section('content')
<h2 style="text-align: center;">Register</h2>

<form method="POST" action="{{ route('register') }}" class="input-aw">
    @csrf

    <div style="margin-bottom: 10px;">
        <input type="text" name="username" placeholder="Username" required value="{{ old('username') }}">
        @error('username')
            <p style="color:red;font-size: 13px;margin:4px 0 0;">{{ $message }}</p>
        @enderror
    </div>

    <div style="margin-bottom: 10px;">
        <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}">
        @error('email')
            <p style="color:red;font-size: 13px;margin:4px 0 0;">{{ $message }}</p>
        @enderror
    </div>

    <div style="margin-bottom: 10px;">
        <input type="password" name="password" placeholder="Password" required>
        @error('password')
            <p style="color:red;font-size: 13px;margin:4px 0 0;">{{ $message }}</p>
        @enderror
    </div>

    <div style="margin-bottom: 10px;">
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
    </div>

    <button type="submit" class="btn-ann">Register</button>
</form>


<a href="{{ route('login') }}" class="inss">Already have an account? Login</a>
@endsection
