@extends('layout/layout-home')

@section('content')
<div style="display:flex;height: 100vh; overflow: hidden;background-color: white;">
    @include('layout/profilebar')
    <div style="display:flex;height: 100vh; overflow: hidden;background-color: white;flex:1">
        <div class="col-md-9 scroll-container-detail143104" style="overflow-y: auto;height: 90vh;background-color: white;">
            <div id="main" style="margin: 0px;background-color: white;">
                <section id="content1">
                    @if(true)
                        <form method="GET" action="{{ route('home') }}" style="margin: 20px;margin-bottom: 13px;margin-left: 0px;gap:5px">
                            <select name="category_id" onchange="this.form.submit()" class="input-question-category" style="width: unset;">
                                <option value="">All Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="order" onchange="this.form.submit()" class="input-question-category" style="width: unset;">
                                <option value="">Order</option>
                                <option value="latest" {{ request('order') == 'latest' ? 'selected' : '' }}>Latest</option>
                                <option value="popular" {{ request('order') == 'popular' ? 'selected' : '' }}>Popular</option>
                            </select>
                            <input type="hidden" name="query" value="{{ request('query') }}">
                            <a href="{{ route('home') }}" class="input-question-category" style="color:#000000;text-decoration:none">Reset</a>
                        </form>
                    @endif

                    @if ($threads->isEmpty())
                        <p style="text-align:center; padding: 2rem;">Thread Not Found</p>
                    @else
                        @foreach($threads as $thread)
                        <div class="article-container" style="height: auto;display: block;">
                            <div class="article-content">
                                <div class="profile-header-profile04" style="display: flex; justify-content: space-between; align-items: center;">
                                    <div style="display: flex; align-items: center;">
                                        <img src="data:image/jpeg;base64,{{ base64_encode($thread->user->photo) }}" alt="Foto Profil"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';" class="profile-img-profile04">
                                        <h3 class="username-profile04">{{ $thread->user->username }}</h3>
                                        <h3 class="username-profile04" style="font-size: 11px;padding-left: 8px;">{{ $thread->created_at->diffForHumans() }}</h3>
                                    </div>
                                    <p style="text-align: right; font-weight: bold;">{{ $thread->category?->name }}</p>
                                </div>
                                <h3 class="article-title">
                                    <a href="{{ route('threads.show', $thread->id) }}">{{ $thread->title }}</a>
                                </h3>
                            </div>
                            <div class="thread-home-image" style="display:flex;justify-content: center;">
                                @if(!empty($thread->base64Image))
                                    <img src="data:image/jpeg;base64,{{ $thread->base64Image }}" alt="" class="thread-home-img"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';" />
                                @endif
                                </div>

                            @auth
                            <div class="vote-container" data-thread-id="{{ $thread->id }}" style="gap:30px;padding-top:6px;justify-content:flex-start;">
                                <div style="display: flex;justify-content:center;align-items:center;gap: 3px;">
                                    <button class="btn-vote" data-vote="1">
                                        @if(Auth::user()->votes->where('thread_id', $thread->id)->first())
                                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">
                                                thumb_up
                                            </span>
                                        @else
                                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 0;">
                                                thumb_up
                                            </span>
                                        @endif
                                    </button>
                                    <span class="vote-score">{{ max($thread->voteScore() ?? 0, 0) }}</span>
                                </div>
                                <div style="padding-top: 2px;">
                                    <a href="{{ route('threads.show', $thread->id) }}" style="text-decoration:none;color:#000000">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f"><path d="M480-80 373-240H160q-33 0-56.5-23.5T80-320v-480q0-33 23.5-56.5T160-880h640q33 0 56.5 23.5T880-800v480q0 33-23.5 56.5T800-240H587L480-80Zm0-144 64-96h256v-480H160v480h256l64 96Zm0-336Z"/></svg>
                                    </a>
                                </div>
                            </div>

                            @else
                                <p>Login untuk memberi vote</p>
                            @endauth

                        </div>
                        @endforeach
                    @endif
                </section>
                <div id="loading" style="text-align:center; display:none">Loading...</div>
            </div>
        </div>
        <div class="scroll-container-detail143104"style="height: 90vh;overflow-y: auto;width: 50%;padding-right: 15px;">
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
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
if ('scrollRestoration' in history) {
history.scrollRestoration = 'manual'; 
}
let offset = 10;
let isLoading = false;
const scrollContainer = document.querySelector('.col-md-9');
const urlParams = new URLSearchParams(window.location.search);
const searchQuery = urlParams.get('query');
const categoryQuery = urlParams.get('category_id');
const orderQuery = urlParams.get('order');

if (!searchQuery && !categoryQuery && !orderQuery){
    scrollContainer.addEventListener('scroll', function () {
        if (scrollContainer.scrollTop + scrollContainer.clientHeight >= scrollContainer.scrollHeight - 100 && !isLoading) {
            isLoading = true;
            document.getElementById('loading').style.display = 'block';
    
            setTimeout(() => {
                fetch("{{ url('/threads/load') }}?offset=" + offset)
                    .then(response => response.json())
                    .then(data => {
                        const container = document.getElementById('content1');
                        data.forEach(thread => {
                            const threadHTML = `
                                <div class="article-container" style="height: auto;display: block;">
                                    <div class="article-content">
                                        <div class="profile-header-profile04" style="display: flex; justify-content: space-between; align-items: center;">
                                            <div style="display: flex; align-items: center;">
                                                <img src="data:image/jpeg;base64,${thread.user_photo}" alt="Foto Profil" 
                                                    onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';"
                                                    class="profile-img-profile04">
                                                <h3 class="username-profile04">${thread.user_username}</h3>
                                                <h3 class="username-profile04" style="font-size: 11px;padding-left: 8px;">${thread.date}</h3>
                                            </div>
                                            <p style="text-align: right; font-weight: bold;">${thread.category}</p>
                                        </div>
                                        <h3 class="article-title">
                                            <a href="/threads/${thread.id}">${thread.title}</a>
                                        </h3>
                                    </div>
                                    <div class="thread-home-image" style="display:flex;justify-content: center;">
                                    @if(!empty($thread->base64Image))
                                        <img src="data:image/jpeg;base64,${thread.base64Image}" alt="" class="thread-home-img"
                                            onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';" />
                                    @endif
                                    </div>
                                    <div class="vote-container" data-thread-id="${thread.id}" style="gap:30px;padding-top:6px;justify-content: flex-start;">
                                        <div style="display: flex;justify-content:center;align-items:center;gap: 3px;">
                                            <button class="btn-vote" data-vote="1">
                                                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' ${thread.userVote == 1 ? 1 : 0};">
                                                    thumb_up
                                                </span>
                                            </button>
                                            <span class="vote-score">${thread.voteScore}</span>
                                        </div>
                                        <div style="padding-top: 2px;">
                                            <a href="/threads/${thread.id}" style="text-decoration:none;color:#000000">
                                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f"><path d="M480-80 373-240H160q-33 0-56.5-23.5T80-320v-480q0-33 23.5-56.5T160-880h640q33 0 56.5 23.5T880-800v480q0 33-23.5 56.5T800-240H587L480-80Zm0-144 64-96h256v-480H160v480h256l64 96Zm0-336Z"/></svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            `;
                            container.insertAdjacentHTML('beforeend', threadHTML);
                        });

                        offset += data.length;
                        isLoading = false;
                        if (data.length === 0) {
                            document.getElementById('loading').textContent = 'End of Content';
                        } else {
                            document.getElementById('loading').style.display = 'none';
                        }
                    })
                    .catch(error => {
                        console.error('Error loading more threads:', error);
                        isLoading = false;
                    });
            }, 500);
        }
    });

}

</script>
<script>
$(document).on('click', '.btn-vote', function(e) {
    e.preventDefault();

    let button = $(this);
    let container = button.closest('.vote-container');
    let threadId = container.data('thread-id');
    let vote = button.data('vote');

    $.ajax({
        url: `/threads/${threadId}/vote`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            vote: vote
        },
        success: function(response) {
            container.find('.vote-score').text(response.score);
            container.find('.btn-vote').each(function() {
                let btn = $(this);
                let btnVoteValue = btn.data('vote'); // 1 atau -1
                
                if (response.userVote === 0) {
                    // Tidak ada vote, semua 0
                    btn.find('span.material-symbols-outlined').css('font-variation-settings', "'FILL' 1");
                } else if (btnVoteValue == response.userVote) {
                    btn.find('span.material-symbols-outlined').css('font-variation-settings', "'FILL' 0");
                } else {
                    btn.find('span.material-symbols-outlined').css('font-variation-settings', "'FILL' 1");
                }
            });
        },
        error: function(xhr) {
            alert('Gagal melakukan vote, silakan login terlebih dahulu.');
        }
    });
});
</script>
<script>
  document.querySelectorAll('.btn-vote').forEach(button => {
    button.addEventListener('click', () => {
      document.querySelectorAll('.btn-vote').forEach(btn => btn.classList.remove('active-vote'));
      button.classList.add('active-vote');
    });
  });
</script>
@endsection