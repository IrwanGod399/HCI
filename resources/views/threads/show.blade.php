@extends('layout/layout-home')

@section('content')
<div style="display:flex;height: 100vh; overflow: hidden;background-color: white;">
    @include('layout/profilebar')
    <div style="display:flex;height: 100vh; overflow: hidden;background-color: white;flex:1">
        <div class="col-md-9 scroll-container-detail143104" style="overflow-y: auto;height: 90vh;background-color: white;">
            <div id="main" style="margin: 0px;">
                <section id="content1">
                    <div class="article-container" style="height: auto;display: block;">
                        <div class="article-content">
                            <div class="profile-header-profile04" style="display: flex; justify-content: space-between; align-items: center;">
                                <div style="display: flex; align-items: center;">
                                    <img src="data:image/jpeg;base64,{{ base64_encode($threads->user->photo) }}" alt="Foto Profil"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';" class="profile-img-profile04">
                                    <h3 class="username-profile04">{{ $threads->user->username }}</h3>
                                </div>
                                <p style="text-align: right; font-weight: bold;">{{ $threads->category?->name }}</p>
                            </div>
                            <h3 class="article-title">
                                <p>{{ $threads->title }}</p>
                            </h3>
                        </div>
                        @if(!empty($threads->base64Image))
                            <div class="thread-home-image" style="display:flex;justify-content: center;">
                                    <img src="data:image/jpeg;base64,{{ $threads->base64Image }}" alt="" class="thread-home-img"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';" />
                            </div>
                        @endif
                        <div class="vote-container" data-thread-id="{{ $threads->id }}" style="gap:30px;padding-top:6px;justify-content:flex-start;">
                            <div style="display: flex;justify-content:center;align-items:center;gap: 3px;">
                                <button class="btn-vote" data-vote="1">
                                    @if(Auth::user()->votes->where('thread_id', $threads->id)->first())
                                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">
                                            thumb_up
                                        </span>
                                    @else
                                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 0;">
                                            thumb_up
                                        </span>
                                    @endif
                                </button>
                                <span class="vote-score">{{ max($threads->voteScore() ?? 0, 0) }}</span>
                            </div>
                        </div>
                        <p style="font-size: 17px;margin-top: 20px;margin-bottom:40px">{{ $threads->description }}</p>
                        <form id="commentForm">
                            @csrf
                            <div class="comment-box">
                                <textarea name="comment" class="comment-input" placeholder="Write a comment..."></textarea>
                                <input type="hidden" name="thread_id" value="{{ $threads->id }}">
                                <div class="comment-actions">
                                    <div class="buttons">
                                        <button type="submit" class="comment-button">Comment</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <hr>
                        <div class="comments" style="margin-left: 50px;margin-right: 50px;">
                            @foreach($comments as $comment)
                                <div class="comment-box">
                                    <div class="comment-content143104">
                                        <div class="profile-header-profile04" style="margin-bottom: 0px;">
                                            <img src="data:image/jpeg;base64,{{ base64_encode($comment->user->photo) }}" alt="Foto Profil"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';" 
                                            class="profile-img-profile04-comment">
                                            <p class="font-size14"><strong>{{ $comment->user->username }}</strong></p>
                                        </div>
                                        <p style="padding-left: 28px;font-size: 12px;">{{ $comment->comment }}</p>
                                        <button class="show-reply-form" style="background: none; border: none;cursor: pointer; padding: 0; margin-top: 4px;">Reply</button>
                                        <button onclick="toggleReplies(this)" style="background: none; border: none;cursor: pointer; padding: 0; margin-top: 4px;padding-left: 16px;">
                                            Comments({{ $comment->replies->count() }})
                                        </button>
                                        <div class="replies" style="display: none;">
                                            @foreach($comment->replies as $reply)
                                                <div class="reply">
                                                    <div class="comment-content">
                                                        <div class="profile-header-profile04" style="margin-bottom: 0px;">
                                                            <img src="data:image/jpeg;base64,{{ base64_encode($reply->user->photo)}}" alt="Foto Profil"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';" 
                                                            class="profile-img-profile04-comment">
                                                            <p class="font-size14"><strong>{{ $reply->user->username }}</strong></p>
                                                        </div>
                                                        <p style="padding-left: 28px;font-size: 12px;">{{ $reply->comment }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>


                                        {{-- Form untuk menambahkan balasan (disembunyikan dulu) --}}
                                        <form class="replyForm" style="display: none; margin-top: 10px;">
                                            @csrf
                                            <div class="comment-box">
                                                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                                <input type="hidden" name="thread_id" value="{{ $threads->id }}">
                                                <textarea class="comment-input" name="comment" placeholder="Balas komentar ini"></textarea>
                                                <div class="comment-actions">
                                                    <div class="buttons">
                                                        <button type="submit" class="comment-button">Kirim Balasan</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                </div>
                            @endforeach
                        </div>

                    </div>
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
</script>
<script>
    $('#commentForm').submit(function(e) {
        e.preventDefault(); // mencegah form reload

        let formData = $(this).serialize(); // ambil data dari form

        $.ajax({
            url: '{{ route("comments.store", $threads->id) }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                let newCommentHtml = `
                    <div class="comment-box">
                        <div class="comment-content143104">
                            <div class="profile-header-profile04" style="margin-bottom: 0px;">
                                <img src="data:image/jpeg;base64,${response.photo}" alt="Foto Profil"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';" 
                                    class="profile-img-profile04-comment">
                                <p class="font-size14"><strong>${response.user}</strong></p>
                            </div>
                            <p style="padding-left: 28px;font-size: 12px;">${response.comment}</p>
                            <button class="show-reply-form" style="background: none; border: none; color: #3b82f6; cursor: pointer; padding: 0; margin-top: 4px;">Reply</button>

                            <!-- Tempat balasan (kosong awalnya) -->

                            <form class="replyForm" style="display: none; margin-top: 10px;">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="comment-box">
                                    <input type="hidden" name="parent_id" value="${response.comment_id}">
                                    <input type="hidden" name="thread_id" value="{{ $threads->id }}">
                                    <textarea class="comment-input" name="comment" placeholder="Balas komentar inisss"></textarea>
                                    <div class="comment-actions">
                                        <div class="buttons">
                                            <button type="submit" class="comment-button">Kirim Balasan</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                `;

                $('.comments').prepend(newCommentHtml);
                $('#commentForm textarea').val('');
            },
            error: function(xhr) {
                alert('Gagal mengirim komentar.');
            }
        });
    });
</script>
<script>
    $(document).on('click', '.show-reply-form', function () {
        $('.replyForm').not($(this).nextAll('.replyForm:first')).slideUp();
        $(this).nextAll('.replyForm:first').slideToggle();
    });
</script>
<script>
    // Toggle form balasan saat tombol 'Reply' diklik
$(document).on('submit', '.replyForm', function(e) {
    e.preventDefault();
    let form = $(this);
    let formData = form.serialize();

    $.ajax({
        url: '{{ route("comments.store", $threads->id) }}',
        method: 'POST',
        data: formData,
        success: function(response) {
            form.before(`
                <div class="">
                    <div class="comment-content">
                        <div class="profile-header-profile04" style="margin-bottom: 0px;">
                            <img src="data:image/jpeg;base64,${response.photo}" alt="Foto Profil"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';" 
                            class="profile-img-profile04-comment">
                            <p class="font-size14"><strong>${response.user}</strong></p>
                        </div>
                        <p style="padding-left: 28px;font-size: 12px;">${response.comment}</p>
                    </div>
                </div>
            `);
            form.find('textarea').val('');
        },
        error: function(xhr) {
            alert('Gagal mengirim balasan.');
        }
    });
});
</script>
<script>
function toggleReplies(button) {
    const repliesDiv = button.nextElementSibling;
    if (repliesDiv.style.display === "none") {
        repliesDiv.style.display = "block";
        button.textContent = "Sembunyikan balasan";
    } else {
        repliesDiv.style.display = "none";
        button.textContent = "Lihat balasan (" + repliesDiv.children.length + ")";
    }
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
@endsection