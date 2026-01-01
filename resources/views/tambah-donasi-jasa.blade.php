<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Donasi Jasa - Si Kamba</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold text-blue-600 mb-6">🤝 Donasi Tenaga & Keahlian</h2>
        
        <form action="{{ route('jasa.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Jasa / Keahlian</label>
                <input type="text" name="nama_jasa" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600" placeholder="Contoh: Les Privat Bahasa Inggris" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                <select name="kategori" class="w-full px-3 py-2 border rounded-lg">
                    <option value="Pendidikan">Pendidikan (Les/Tutor)</option>
                    <option value="Desain">Desain & Kreatif</option>
                    <option value="Teknologi">Teknologi & Komputer</option>
                    <option value="Tenaga">Bantuan Tenaga (Angkut/Bersih)</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Hari Ketersediaan</label>
                <input type="text" name="hari" class="w-full px-3 py-2 border rounded-lg" placeholder="Contoh: Sabtu & Minggu Siang">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Singkat</label>
                <textarea name="deskripsi" class="w-full px-3 py-2 border rounded-lg" rows="2" required></textarea>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-800 transition">
                Tawarkan Jasa
            </button>
            <a href="{{ route('dashboard') }}" class="block text-center text-gray-500 mt-4 text-sm">Kembali</a>
        </form>
    </div>
</body>
</html>