<div id="modal" class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50">

    <div class="bg-white w-[420px] rounded-xl p-6 relative">
        <h2 class="font-bold text-lg mb-4">Tambah Barang Baru</h2>

        <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-3">

                <input type="text" name="nama_barang"
                    placeholder="Nama Barang"
                    class="w-full border rounded-lg px-3 py-2">

                <textarea name="deskripsi"
                    placeholder="Deskripsi"
                    class="w-full border rounded-lg px-3 py-2"></textarea>

                <select name="kondisi"
                    class="w-full border rounded-lg px-3 py-2">
                    <option value="">Pilih Kondisi</option>
                    <option>Baik</option>
                    <option>Seperti Baru</option>
                    <option>Rusak Ringan</option>
                </select>

                <input type="text" name="pemilik"
                    placeholder="Nama Pemilik"
                    class="w-full border rounded-lg px-3 py-2">

                <input type="file" name="gambar" class="w-full">

            </div>

            <div class="flex justify-end gap-2 mt-6">
                <button type="button"
                        onclick="closeModal()"
                        class="px-4 py-2 border rounded-lg">
                    Batal
                </button>
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                    Simpan
                </button>
            </div>
        </form>

        <button onclick="closeModal()" class="absolute top-3 right-3">✕</button>
    </div>

</div>
