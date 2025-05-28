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
                            <div class="profile-header-profile04">
                                <img src="data:image/jpeg;base64,{{ base64_encode($threads->user->photo) }}" alt="Foto Profil"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';" 
                                    class="profile-img-profile04">
                                <h3 class="username-profile04">{{ $threads->user->username }}</h3>
                            </div>
                            <h3 class="article-title">
                                <p>{{ $threads->title }}</p>
                            </h3>
                        </div>
                        <div class="thread-home-image" style="display:flex;justify-content: center;">
                                <img src="data:image/jpeg;base64,{{ $threads->base64Image }}" alt="" class="thread-home-img"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';" />
                        </div>
                        <p style="font-size: 17px;margin-top: 10px;">{{ $threads->description }}</p>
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
                        <div class="comments">
                            @foreach($comments as $comment)
                                <div class="comment-box">
                                    <div class="comment-content">
                                        <p><strong>{{ $comment->user->username }}</strong>: {{ $comment->comment }}</p>

                                        {{-- Tombol untuk menampilkan form balasan --}}
                                        <button class="show-reply-form" style="background: none; border: none; color: #3b82f6; cursor: pointer; padding: 0; margin-top: 4px;">Reply</button>

                                        {{-- Menampilkan balasan untuk komentar ini --}}
                                        @foreach($comment->replies as $reply)
                                            <div class="">
                                                <div class="comment-content">
                                                    <p><strong>{{ $reply->user->username }}</strong>: {{ $reply->comment }}</p>
                                                </div>
                                            </div>
                                        @endforeach

                                        {{-- Form untuk menambahkan balasan (disembunyikan dulu) --}}
                                        <!-- <form class="replyForm" style="display: none; margin-top: 10px;">
                                            @csrf
                                            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                            <input type="hidden" name="thread_id" value="{{ $threads->id }}">
                                            <textarea name="comment" placeholder="Balas komentar ini"></textarea>
                                            <button type="submit">Kirim Balasan</button>
                                        </form> -->
                                        <form id="replyForm" style="display: none; margin-top: 10px;">
                                            @csrf
                                            <div class="reply-box">
                                                <textarea name="comment" class="comment-input" placeholder="Write a comment..."></textarea>
                                                <input type="hidden" name="thread_id" value="{{ $threads->id }}">
                                                <div class="comment-actions">
                                                    <div class="buttons">
                                                        <button type="submit" class="comment-button">Comment</button>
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
                        <div class="comment-content">
                            <p><strong>${response.user}</strong>: ${response.comment}</p>

                            <button class="show-reply-form" style="background: none; border: none; color: #3b82f6; cursor: pointer; padding: 0; margin-top: 4px;">Reply</button>

                            <!-- Tempat balasan (kosong awalnya) -->

                            <form id="replyForm" style="display: none; margin-top: 10px;">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="reply-box">
                                    <input type="hidden" name="parent_id" value="${response.comment_id}">
                                    <input type="hidden" name="thread_id" value="{{ $threads->id }}">
                                    <textarea name="comment" placeholder="Balas komentar ini"></textarea>
                                    <div class="comment-actions">
                                        <div class="buttons">
                                            <button type="submit" class="comment-button">Comment</button>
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
                        <p><strong>${response.user}</strong>: ${response.comment}</p>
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

@endsection