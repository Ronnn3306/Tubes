<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-10 rounded-lg shadow-lg text-center w-96">
        <h1 class="text-2xl font-bold mb-4">Selamat Datang</h1>
        <p class="text-gray-600 mb-8">
            Silakan login atau daftar untuk melanjutkan
        </p>

        <div class="space-y-4">
            <a href="{{ route('login') }}"
               class="block w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="block w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">
                Daftar Sekarang
            </a>
        </div>
    </div>

</body>
</html>
