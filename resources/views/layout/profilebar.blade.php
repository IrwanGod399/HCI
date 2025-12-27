<div style="display: flex;justify-content: center;align-items: center;padding-right: 10px;">
    <aside class="sidebar">
        <a href="{{route('home')}}">
            <svg width="24" height="24" viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg" class="sidebar-icon home-icon">
                <path d="M280.37 148.26L96 300.11V464a16 16 0 0 0 16 16l112-.29a16 16 0 0 0 16-15.74V368a16 16 0 0 1 16-16h64a16 16 0 0 1 16 16v95.88a16 16 0 0 0 16 15.74l112 .29a16 16 0 0 0 16-16V300L295.67 148.26a12.19 12.19 0 0 0-15.3 0zM571.6 251.47L488 182.56V44a12 12 0 0 0-12-12h-56a12 12 0 0 0-12 12v72.61L318.47 43a48 48 0 0 0-61 0L4.34 251.47A12 12 0 0 0 0 260.07a12 12 0 0 0 2.6 7.6l20.3 25a12 12 0 0 0 16.9 1.6l235.1-193a12.19 12.19 0 0 1 15.3 0l235.1 193a12 12 0 0 0 16.9-1.6l20.3-25a12 12 0 0 0-1.6-16.9z"/>
            </svg>
        </a>
        <svg class="sidebar-icon user-icon" viewbox="0 0 24 24">
            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
        </svg>
        <a href="/profile">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" id="settings" class="sidebar-icon settings-icon">
                <path fill="none" d="M0 0h24v24H0V0z"></path>
                <path d="M19.43 12.98c.04-.32.07-.64.07-.98s-.03-.66-.07-.98l2.11-1.65c.19-.15.24-.42.12-.64l-2-3.46c-.12-.22-.39-.3-.61-.22l-2.49 1c-.52-.4-1.08-.73-1.69-.98l-.38-2.65C14.46 2.18 14.25 2 14 2h-4c-.25 0-.46.18-.49.42l-.38 2.65c-.61.25-1.17.59-1.69.98l-2.49-1c-.23-.09-.49 0-.61.22l-2 3.46c-.13.22-.07.49.12.64l2.11 1.65c-.04.32-.07.65-.07.98s.03.66.07.98l-2.11 1.65c-.19.15-.24.42-.12.64l2 3.46c.12.22.39.3.61.22l2.49-1c.52.4 1.08.73 1.69.98l.38 2.65c.03.24.24.42.49.42h4c.25 0 .46-.18.49-.42l.38-2.65c.61-.25 1.17-.59 1.69-.98l2.49 1c.23.09.49 0 .61-.22l2-3.46c.12-.22.07-.49-.12-.64l-2.11-1.65zM12 15.5c-1.93 0-3.5-1.57-3.5-3.5s1.57-3.5 3.5-3.5 3.5 1.57 3.5 3.5-1.57 3.5-3.5 3.5z"></path>
            </svg>
        </a>
    </aside>
</div>
<div class="xcxx" style="margin-left: -30px;">
    <div class="scroll-container-detail143104"style="height: 90vh;overflow-y: auto;width: auto;margin: 30px;">
        <nav class="navbar navbar-default"style="height: 90vh;overflow-y: auto;border: 0px solid transparent;background-color: white;">
            <div class="profile-sidebar">
                <div class="wadah-foto-profile">
                    <div class="foto-profile">
                        <img src="data:image/jpeg;base64,{{ base64_encode(Auth::user()->photo) }}"alt="Foto Profil"onerror="this.onerror=null;this.src='{{ asset('image/images.png') }}';"style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
                    </div>
                </div>
                <div class="wadah-info-user">
                <strong>{{ Auth::user()->username }}</strong>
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
            </div>
        </nav>
    </div>
</div>