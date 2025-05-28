@extends('auth/layout')

@section('content')
<h2 style="text-align: center;">Change Password</h2>

@if(session('status'))
    <div style="color: green;">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('reset-password') }}">
    @csrf
    <input type="password" name="current_password" placeholder="Current Password" required><br><br>
    <input type="password" name="new_password" placeholder="New Password" required><br><br>
    <input type="password" name="new_password_confirmation" placeholder="Confirm New Password" required><br><br>
    <button type="submit">Ubah Password</button>
</form>
@endsection