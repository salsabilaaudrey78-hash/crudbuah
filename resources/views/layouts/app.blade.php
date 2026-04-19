<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buah CRUD</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-green-600 shadow mb-8">
        <div class="container mx-auto px-4 py-4">
            <a href="{{ route('fruits.index') }}" class="text-white text-xl font-bold">Aplikasi Data Buah</a>
        </div>
    </nav>

    <div class="container mx-auto px-4">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="mt-12 py-6 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} Aplikasi Data Buah CRUD Laravel.
    </footer>
</body>
</html>
