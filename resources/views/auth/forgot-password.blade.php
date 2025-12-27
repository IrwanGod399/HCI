@extends('auth/layout')

@section('content')
<h2 style="text-align: center;">Change Password</h2>

@if(session('status'))
    <div style="color: green;">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('reset-password') }}" class="input-aw">
    @csrf
    <input type="password" name="current_password" placeholder="Current Password" required>
    <input type="password" name="new_password" placeholder="New Password" required>
    <input type="password" name="new_password_confirmation" placeholder="Confirm New Password" required>
    <button type="submit" class="btn-ann">Change Password</button>
</form>
@endsection