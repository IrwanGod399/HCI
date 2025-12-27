@extends('auth/layout')

@section('content')
<h2 style="text-align: center;">Login</h2>

@if(session('status'))
    <div style="color: green;">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('login') }}" class="input-aw">
    @csrf
    <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}">
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" class="btn-ann">Login</button>
</form>

<a href="{{ url('/auth/google') }}">
    <button class="btn-google">Continue With
        <img src="https://www.google.com/images/branding/googlelogo/2x/googlelogo_color_92x30dp.png" alt="Google Logo" class="google-icon" />
    </button>
</a>

<a href="{{ route('register') }}" class="inss">Don't have an account? Register</a>

@endsection
