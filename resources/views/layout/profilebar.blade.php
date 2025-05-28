<div class="scroll-container-detail143104"style="height: 90vh;overflow-y: auto;width: 272px;">
    <nav class="navbar navbar-default"style="height: 90vh;overflow-y: auto;border: 0px solid transparent;background-color: white;">
        <div class="profile-sidebar">
            <div class="wadah-foto-profile">
                <div class="foto-profile">
                    <img src="data:image/jpeg;base64,{{ base64_encode(Auth::user()->photo) }}"alt="Foto Profil"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';"style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
                </div>
            </div>
            <div class="wadah-info-user">
            <p>Welcome, <strong>{{ Auth::user()->username }}</strong></p>
            </div>
            <div class="wadah-info-user">
                <div class="info-user">
                    <strong>{{ Auth::user()->threads->count() }}</strong>
                    <P>Post</P>
                </div>
                <div class="info-user">
                    <strong>{{ Auth::user()->points }}</strong>
                    <P>Point</P>
                </div>
            </div>
            <a href="/profile" style="text-decoration: none;color:black;padding-left:10px">
                <div style="display: flex;justify-content:flex-start;padding-left:10px">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1E124A"><path d="m370-80-16-128q-13-5-24.5-12T307-235l-119 50L78-375l103-78q-1-7-1-13.5v-27q0-6.5 1-13.5L78-585l110-190 119 50q11-8 23-15t24-12l16-128h220l16 128q13 5 24.5 12t22.5 15l119-50 110 190-103 78q1 7 1 13.5v27q0 6.5-2 13.5l103 78-110 190-118-50q-11 8-23 15t-24 12L590-80H370Zm70-80h79l14-106q31-8 57.5-23.5T639-327l99 41 39-68-86-65q5-14 7-29.5t2-31.5q0-16-2-31.5t-7-29.5l86-65-39-68-99 42q-22-23-48.5-38.5T533-694l-13-106h-79l-14 106q-31 8-57.5 23.5T321-633l-99-41-39 68 86 64q-5 15-7 30t-2 32q0 16 2 31t7 30l-86 65 39 68 99-42q22 23 48.5 38.5T427-266l13 106Zm42-180q58 0 99-41t41-99q0-58-41-99t-99-41q-59 0-99.5 41T342-480q0 58 40.5 99t99.5 41Zm-2-140Z"/></svg>
                    <p style="padding: 1px;font-size: 16px;">Settings</p>
                </div>
            </a>
        </div>
    </nav>
</div>