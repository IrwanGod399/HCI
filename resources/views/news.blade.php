@extends('layout/layout-home')

@section('content')
<div style="display:flex;height: 100vh; overflow: hidden;background-color: white;">
    @include('layout/profilebar')
    <div style="flex: 1">
        <div class="scroll-container-detail143104"style="height: 90vh;overflow-y: auto;">
            @foreach($articles as $article)
                <div class="article-container">
                    <div class="article-image">
                        @if($article->image_url)
                            <img src="{{ $article->image_url }}" alt="Image" class="article-img">
                        @else
                            <p>No image available</p>
                        @endif
                    </div>
                    <div class="article-content">
                        <h3 class="article-title" style="margin-top: 0px"> 
                            <a href="{{ $article->get_link() }}" target="_blank">{{ $article->get_title() }}</a>
                        </h3>
                        <small class="article-date">{{ $article->get_date('j F Y, H:i')}} info@thehackernews.com</small>
                        <p class="article-description">{!! $article->get_description() !!}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection