<header>
    <div class="header_top">
        <div class="container">
            <a href="mailto:autohzaca@gmail.com">Сотрудничество? Напишите нам: autohz@gmail.com</a>
            <div class="social">
                <a href="https://web.telegram.org/k/"><i class="fa-brands fa-telegram"></i></a>
                <a href="https://vk.com/"><i class="fa-brands fa-vk"></i></a>
                <a href="https://www.youtube.com/?app=desktop&hl=ru"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>
    </div>
    <div class="header__content container">
        <a href="/">
            <div class="logo"></div>
        </a>
        <nav class="header__nav">
            <a href="{{ route('courses_index') }}" class="nav__link">Курсы</a>
            @auth
                <a href="{{ route('courses.mine') }}" class="nav__link">Мои курсы</a>
            @endauth
            <a href="{{ route('forum.index') }}" class="nav__link">Форум</a>
            <a href="{{ route('posts_index') }}" class="nav__link">Новости</a>
        </nav>
        <div class="autoreg">
            <div class="theme dark"></div>
            @auth
                <a href="{{ route('profile') }}"><img id="img" src="{{ asset('' . auth()->user()->image) }}"
                        alt="profile"></a>
            @else
                <div class="log">
                    <a href="{{ route('login') }}" class="btn active">Вход</a>
                    <a href="{{ route('register') }}" class="btn">Регистрация</a>
                </div>
            @endauth
            <div class="burger">
                <img class="burger__btn" src="{{ asset('assets/img/burger.svg') }}" alt="">
                <div class="burger__menu">
                    <a href="{{ route('courses_index') }}" class="nav__link">Курсы</a>
                    @auth
                        <a href="{{ route('courses.mine') }}" class="nav__link">Мои курсы</a>
                    @endauth
                    <a href="{{ route('forum.index') }}" class="nav__link">Форум</a>
                    <a href="{{ route('posts_index') }}" class="nav__link">Новости</a>
                    @auth
                    @else
                        <div class="log">
                            <a href="{{ route('login') }}" class="btn active">Вход</a>
                            <a href="{{ route('register') }}" class="btn">Регистрация</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>

    </div>
</header>
