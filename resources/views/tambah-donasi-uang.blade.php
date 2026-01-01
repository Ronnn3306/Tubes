<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Donasi Uang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold text-[#8a1b28] mb-6">💰 Donasi Dana Pendidikan</h2>
        
        <form action="{{ route('uang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nominal Donasi (Rp)</label>
                <input type="number" name="jumlah" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-[#8a1b28]" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Metode Pembayaran</label>
                <select name="metode" class="w-full px-3 py-2 border rounded-lg">
                    <option value="QRIS">QRIS (Scan Barcode)</option>
                    <option value="Transfer BNI">Transfer Bank BNI</option>
                    <option value="Transfer Mandiri">Transfer Bank Mandiri</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Upload Bukti Transfer</label>
                <input type="file" name="bukti" class="w-full px-3 py-2 border rounded-lg text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-50 file:text-yellow-700 hover:file:bg-yellow-100">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Pesan Semangat</label>
                <textarea name="pesan" class="w-full px-3 py-2 border rounded-lg" rows="2"></textarea>
            </div>

            <button type="submit" class="w-full bg-[#8a1b28] text-white font-bold py-2 px-4 rounded-lg hover:bg-red-800 transition">
                Konfirmasi Donasi
            </button>
            <a href="{{ route('dashboard') }}" class="block text-center text-gray-500 mt-4 text-sm">Kembali</a>
        </form>
    </div>
</body>
</html>