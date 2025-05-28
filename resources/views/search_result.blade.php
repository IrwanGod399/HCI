@extends('layout/layout-home')

@section('content')
    <h2>Search Results for "{{ $query }}"</h2>

    @if($threads->isEmpty())
        <p>No threads found.</p>
    @else
        @foreach($threads as $thread)
            <div>
                <h3><a href="{{ route('threads.show', $thread->id) }}">{{ $thread->title }}</a></h3>
                <p>{{ Str::limit($thread->description, 100) }}</p>
            </div>
        @endforeach
    @endif
@endsection
