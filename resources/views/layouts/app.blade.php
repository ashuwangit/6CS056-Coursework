<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MealMood</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-orange-50 text-gray-800">
    <nav class="flex flex-wrap items-center justify-between gap-3 bg-orange-600 px-4 py-3 text-white">
        <a href="{{ route('dashboard') }}" class="text-xl font-bold">MealMood</a>
        <div class="flex items-center gap-4">
            @auth
                <a href="{{ route('discover') }}">Discover</a>
                <a href="{{ route('meals.index') }}">Meals</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin') }}">Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button>Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </nav>
    <main class="mx-auto max-w-4xl p-4">
        @if (session('success'))
            <p class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <ul class="mb-4 rounded bg-red-100 p-3 text-red-800">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        @yield('content')
    </main>
</body>
</html>
