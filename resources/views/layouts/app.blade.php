<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Laravel 2FA App') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 font-sans">
    <nav class="bg-white border-b shadow-sm p-3">
        <div class="max-w-6xl mx-auto flex justify-between">
            <a href="/" class="font-bold text-lg">{{ config('app.name') }}</a>
            <div class="space-x-3">
                @auth
                    <a href="{{ route('profile.2fa.edit') }}" class="text-sm hover:underline">2FA Settings</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="text-sm text-red-600 hover:underline">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="py-10 px-4">
        @yield('content')
    </main>
</body>

</html>
