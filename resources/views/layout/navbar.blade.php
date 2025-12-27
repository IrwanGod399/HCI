<div class="navbar-detail143104">
    
    <div class="logo">
        <a href="{{route('home')}}" style="color: black;text-decoration: none;"><img src="{{ asset('image/logo.png') }}" alt="" style="width: auto;height: 30px;margin-top: -5px;"> Cage</a>
    </div>
    <!-- <input type="text" placeholder="Search..."> -->
    <form action="{{ route('threads.search') }}" method="GET">
        <input type="text" id="search" name="query" placeholder="Search..." value="{{ request('query') }}" style="width: 600px;">
    </form>


    <div class="menu" style="justify-content: center;align-items: center;">
        <a href="/question" style="display:flex;justify-content:center;align-items:center"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1E124A"><path d="M440-440H200v-80h240v-240h80v240h240v80H520v240h-80v-240Z"/></svg>Create</a>


        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" style="background: none; border: none; cursor: pointer;">
                Logout
            </button>
        </form>
    </div>
</div>
