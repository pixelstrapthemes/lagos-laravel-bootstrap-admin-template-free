<header>
    <nav class="navbar navbar-b navbar-dark navbar-trans navbar-expand-xl fixed-top nav-padding" id="sidebar-menu"><a
            class="navbar-brand p-0" href="#"><img class="img-fluid"
                src="{{ asset($content['header']['logo']) }}" alt=""></a>
        <div class="navbar-collapse justify-content-center collapse hidenav" id="navbarDefault">
            <ul class="navbar-nav navbar_nav_modify" id="scroll-spy">
                @isset($content['header']['menus'])
                @forelse ($content['header']['menus'] ?? [] as $menu)
                <li class="nav-item">
                    <a class="nav-link" href="#{{ strtolower($menu) }}">{{ $menu }}</a>
                </li>
                @empty
                <p>not found</p>
                @endforelse
                @endisset
                @if ($content['header']['links']['text1'] != null && $content['header']['links']['url1'] != null)
                <li class="nav-item"><a class="nav-link" href="{{ $content['header']['links']['url1'] }}"
                        target="_blank">{{ $content['header']['links']['text1'] }}</a></li>
                @endif

                @if ($content['header']['links']['text2'] != null && $content['header']['links']['url2'] != null)
                <li class="nav-item"><a class="nav-link" href="{{ $content['header']['links']['url2'] }}"
                        target="_blank">{{ $content['header']['links']['text2'] }}</a></li>
                @endif
            </ul>
        </div>
        @if ($content['header']['btn_url'] != null && $content['header']['btn_text'] != null)
        <div class="buy-btn ms-auto"><a class="nav-link js-scroll" href="{{ $content['header']['btn_url'] }}"
                target="_blank"><span>{{ $content['header']['btn_text'] }}</span><i class="fa fa-shopping-cart"></i></a></div>
        @endif
        @if (Auth::check())
        <div class="buy-btn">
            <a class="nav-link js-scroll" href="{{ route('admin.default_dashboard') }}"
                target="_blank"><span>Dashboard</span><i class="fa fa-home"></i></a>
        </div>
        @else
        <div class="buy-btn">
            <a class="nav-link js-scroll" href="{{ route('login') }}" target="_blank"><span>Login</span><i class="fa fa-sign-in"></i></a>
        </div>
        @endif
        <button class="navbar-toggler navabr_btn-set custom_nav ms-2" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarDefault" aria-controls="navbarDefault" aria-expanded="false"
            aria-label="Toggle navigation"><span></span><span></span><span></span></button>
    </nav>
</header>