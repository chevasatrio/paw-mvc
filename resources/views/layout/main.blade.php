<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek App - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">
    
    <nav class="bg-blue-600 p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <a href="#" class="text-white text-xl font-bold uppercase tracking-wider">Apotek Kita</a>
            <div class="space-x-4">
                <a href="/obat" class="text-blue-100 hover:text-white transition">Daftar Obat</a>
                <a href="#" class="text-blue-100 hover:text-white transition">Transaksi</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto mt-10 p-4">
        <div class="bg-white shadow-md rounded-lg p-6">
            @yield('content')
        </div>
    </main>

    <footer class="text-center mt-10 pb-10 text-gray-500 text-sm">
        &copy; 2025 Praktikum PAW - Arsitektur MVC Laravel
    </footer>

</body>
</html>