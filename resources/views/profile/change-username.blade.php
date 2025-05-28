@extends('auth/layout')

@section('content')
<h2 style="text-align: center;">Change Password</h2>

@if(session('status'))
    <div style="color: green;">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('update.username') }}">
    @csrf
    <input type="text" name="username" placeholder="New Username" required><br>
    @error('username')
        <p style="color:red;font-size: 13px;margin:0px 0 0;">{{ $message }}</p>
    @enderror
    <button type="submit">Change Username</button>
</form>
@endsection