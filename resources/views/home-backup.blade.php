@extends('layout/layout')

@section('content')
<section class="main-content920">
    <div class="container">
        <div class="row" style="display: flex; justify-content: center;">
            <aside class="col-md-3 sidebar97239" style="margin-top: 0px;">
                <div class="recent-post3290" style="margin: 0px;">
                    <h4>Recent Post</h4>
                    <div class="post-details021"> <a href="#"><h5>How much do web developers</h5></a>
                        <p>I am thinking of pursuing web developing as a career & was ...</p> <small style="color: #848991">July 16, 2017</small> 
                    </div>
                    <hr>
                    <div class="post-details021"> <a href="#"><h5>How much do web developers</h5></a>
                        <p>I am thinking of pursuing web developing as a career & was ...</p> <small style="color: #848991">July 16, 2017</small> 
                    </div>
                    <hr>
                    <div class="post-details021"> <a href="#"><h5>How much do web developers</h5></a>
                        <p>I am thinking of pursuing web developing as a career & was ...</p> <small style="color: #848991">July 16, 2017</small> 
                    </div>
                </div>
            </aside>
            <div class="col-md-9">
                <div id="main" style="margin: 0px;">
                    <section id="content1">
                        @foreach($threads as $thread)
                            <div class="article-container" style="height: auto;display: block;">
                                <div class="article-content">
                                    <h3 class="article-title" style="margin-top: 0px;font-size: 24px;">
                                        <a href="{{ route('threads.show', $thread->id) }}">{{ $thread->title }}</a> 		
                                    </h3>
                                </div>
                                <div class="thread-home-image" style="display:flex;justify-content: center;">
                                        <img src="data:image/jpeg;base64,{{ $thread->base64Image }}" alt="" class="thread-home-img"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';" />
                                </div>
                                <div class="vote-container">
                                    <form>
                                        @csrf
                                        <button class="upvote">
                                            <i class="fas fa-thumbs-up">Upvote</i> 
                                        </button>
                                    </form>
                                    <form>
                                        @csrf
                                            <button class="downvote">
                                                <i class="fas fa-thumbs-down">Downvote</i> 
                                            </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </section>
                    <div id="loading" style="text-align:center; display:none">Loading...</div>
                </div>
            </div>
            <aside class="col-md-3 sidebar97239" style="margin-top: 0px;">
                <div style="display: flex; justify-content: center; ">
                    <a href="/news" style="color: #000000;text-decoration: none;"><h1>Trending News</h1></a>
                </div>
                @foreach($articles as $article)
                    <div class="article-container">
                        <div class="article-home-image">
                            @if($article->image_url)
                                <img src="{{ $article->image_url }}" alt="Image" class="article-home-img">
                            @else
                                <p>No image available</p>
                            @endif
                        </div>
                        <div class="article-content">
                            <h3 class="article-title" style="margin-top: 0px;font-size: 12px;">
                                <a href="{{ $article->get_link() }}" target="_blank">{{ $article->get_title() }}</a>
                            </h3>
                            <small class="article-date">{{ $article->get_date('j F Y, H:i') }}</small>
                        </div>
                    </div>
                @endforeach
            </aside>
        </div>
    </div>
</section>
<script>
let offset = 10;
let isLoading = false;
window.onscroll = function() {
    if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 300 && !isLoading) {
        isLoading = true;
        document.getElementById('loading').style.display = 'block';
        setTimeout(() =>{
            fetch("{{ url('/threads/load') }}?offset=" + offset)
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('content1');
                data.forEach(thread => {
                    const threadHTML = `
                            <div class="article-container" style="height: auto;display: block;">
                                <div class="article-content">
                                    <h3 class="article-title" style="margin-top: 0px;font-size: 24px;">
                                        <a href="{{ route('threads.show', $thread->id) }}">{{ $thread->title }}</a> 		
                                    </h3>
                                </div>
                                <div class="thread-home-image" style="display:flex;justify-content: center;">
                                        <img src="data:image/jpeg;base64,{{ $thread->base64Image }}" alt="" class="thread-home-img"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';" />
                                </div>
                                <div class="vote-container">
                                    <form>
                                        @csrf
                                        <button class="upvote">
                                            <i class="fas fa-thumbs-up">Upvote</i> 
                                        </button>
                                    </form>
                                    <form>
                                        @csrf
                                            <button class="downvote">
                                                <i class="fas fa-thumbs-down">Downvote</i> 
                                            </button>
                                    </form>
                                </div>
                            </div>`;
                    container.insertAdjacentHTML('beforeend', threadHTML);
                });

                offset += data.length;
                isLoading = false;
                if (data.length === 0) {
                    document.getElementById('loading').textContent = 'End of Content';
                }
                else{
                    document.getElementById('loading').style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error loading more threads:', error);
                isLoading = false;
            });
        }, 500)
    }
};
</script>

@endsection