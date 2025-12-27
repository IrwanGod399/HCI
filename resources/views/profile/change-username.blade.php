@extends('auth/layout')

@section('content')
<h2 style="text-align: center;">Change Username</h2>

@if(session('status'))
    <div style="color: green;">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('update.username') }}" class="input-aw">
    @csrf
    <input type="text" name="username" placeholder="New Username" required><br>
    @error('username')
        <p style="color:red;font-size: 13px;margin:0px 0 0;">{{ $message }}</p>
    @enderror
    <button type="submit" class="btn-ann">Change Username</button>
</form>
@endsection