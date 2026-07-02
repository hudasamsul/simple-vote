<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Simple Vote' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <nav class="bg-white shadow">
        <div class="mx-auto max-w-7xl px-6 py-4 flex justify-between">
            <h1 class="font-bold text-xl">
                Simple Vote
            </h1>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="text-red-600">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto mt-8 px-6">

        @yield('content')

    </main>

</body>

</html>
