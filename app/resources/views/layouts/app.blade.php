<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Central User Service</title>
</head>
<body>
    <header>
        <nav>
            @auth
                <a href="{{ route('profile.edit') }}">Profile</a>
                <form action="{{ route('logout') }}" method="post" style="display:inline">@csrf<button>Logout</button></form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
    </header>
    <main>
        @if(session('status'))<div>{{ session('status') }}</div>@endif
        @yield('content')
    </main>
</body>
</html>
