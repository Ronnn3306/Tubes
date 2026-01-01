<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Si Kamba</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .telkom-red { color: #8a1b28; }
        .bg-telkom-red { background-color: #8a1b28; }
        .btn-telkom {
            background: linear-gradient(90deg, #8a1b28 0%, #bd2335 100%);
        }
        .btn-telkom:hover {
            background: linear-gradient(90deg, #6d141f 0%, #a31c2c 100%);
        }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <div class="min-h-screen flex flex-col justify-center items-center pt-6 sm:pt-0">
        
        <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-xl overflow-hidden sm:rounded-[20px] relative">
            
            <a href="{{ route('login') }}" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>

            <div class="text-center mb-8">
                <div class="flex justify-center items-center mb-4">
                    <div class="p-3 bg-red-50 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#8a1b28]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11.536 19.464a.5.5 0 01-.496.225l-2.829-.354-.354-2.829a.5.5 0 01.225-.496l4.678-4.678A6 6 0 1115 7z" />
                        </svg>
                    </div>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Lupa Password?</h2>
                <p class="text-gray-500 mt-2 text-sm">Jangan khawatir. Masukkan email kampus Anda dan kami akan mengirimkan link untuk mereset password.</p>
            </div>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-6">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email Kampus</label>
                    <input id="email" type="email" name="email" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-[#8a1b28] focus:ring focus:ring-[#8a1b28] focus:ring-opacity-20 transition shadow-sm placeholder-gray-400" placeholder="nama@kampus.ac.id" required autofocus>
                </div>

                <button type="submit" class="w-full py-3 px-4 border border-transparent rounded-lg shadow-md text-sm font-bold text-white btn-telkom transition duration-150 ease-in-out hover:shadow-lg">
                    Kirim Link Reset Password
                </button>
            </form>

            <div class="mt-6 text-center text-sm">
                <p class="text-gray-600">Ingat password Anda? <a href="{{ route('login') }}" class="font-bold text-[#8a1b28] hover:underline">Masuk disini</a></p>
            </div>
        </div>
    </div>

</body>
</html>