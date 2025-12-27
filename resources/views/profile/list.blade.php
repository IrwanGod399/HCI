@extends('layout/layout-home')

@section('content')
<div style="display:flex;height: 100vh; overflow: hidden;background-color: white;">
    @include('layout/profilebar')
    <div style="margin: 30px;margin-top: 0px;">
        <h2>Setting</h2>

        @if(session('success'))
            <div style="color: green;">{{ session('success') }}</div>
        @endif
        <div>
            <a href="{{ route('show.username') }}"><p>Change Username</p></a>
        </div>
        <div>
            <a href="{{ route('change-password') }}"><p>Change Password</p></a>
        </div>
        <div>
            <a href="{{ route('profile.showProfile') }}"><p>Change Avatar</p></a>
        </div>
        <div>
            <a href="{{ route('profile.switchaccount') }}"><p>Switch Account</p></a>
        </div>
        <div>
            <a href="{{ route('profile.delete') }}"><p>Delete Account</p></a>
        </div>
    </div>
</div>
@endsection