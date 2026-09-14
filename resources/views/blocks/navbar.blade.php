<nav class="navbar navbar-expand-lg" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('courses.index') }}">Курсы онлайн</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Открыть меню">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Каталог</a></li>
                @auth
                    @if(auth()->user()->isStudent())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('my-courses.*') ? 'active' : '' }}" href="{{ route('my-courses.index') }}">Мои курсы</a></li>
                    @endif
                    @if(auth()->user()->isInstructor())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('instructor.*') ? 'active' : '' }}" href="{{ route('instructor.dashboard') }}">Панель преподавателя</a></li>
                    @endif
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Администрирование</a></li>
                    @endif
                @endauth
            </ul>
            <div class="d-flex align-items-center gap-2">
                @auth
                    <a class="btn btn-link nav-link p-1" href="{{ route('profile.edit') }}">Профиль</a>
                    <span class="text-white small d-none d-lg-inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-light btn-sm text-primary" type="submit">Выйти</button></form>
                @else
                    <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Войти</a>
                    <a class="btn btn-light btn-sm text-primary" href="{{ route('register') }}">Регистрация</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
