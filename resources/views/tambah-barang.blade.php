<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Donasi Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">

    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold text-[#8a1b28] mb-6">Donasi Barang Baru</h2>
        
        <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Barang</label>
                <input type="text" name="nama_barang" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-[#8a1b28]" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Upload Foto Barang</label>
                <input type="file" name="gambar" class="w-full px-3 py-2 border rounded-lg text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-[#8a1b28] hover:file:bg-red-100">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Singkat</label>
                <textarea name="deskripsi" class="w-full px-3 py-2 border rounded-lg" rows="3" required></textarea>
            </div>

            <button type="submit" class="w-full bg-[#8a1b28] text-white font-bold py-2 px-4 rounded-lg hover:bg-red-800 transition">
                Simpan Donasi
            </button>
            <a href="{{ route('dashboard') }}" class="block text-center text-gray-500 mt-4 text-sm">Batal</a>
        </form>
    </div>
</body>
</html>