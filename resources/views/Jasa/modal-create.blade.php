<div id="modal"
     class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

    <div class="bg-white w-full max-w-xl rounded-lg shadow-lg p-6 relative">

        <button onclick="closeModal()"
                class="absolute top-3 right-3 text-xl">
            ✕
        </button>

        <h2 class="text-xl font-bold mb-4 text-center">
            Tambah Jasa
        </h2>

        <form action="{{ route('jasa.store') }}" method="POST">
            @csrf

            <input type="text"
                   name="nama_jasa"
                   class="w-full mb-3 p-2 border rounded"
                   placeholder="Nama Jasa" required>

            <input type="text"
                   name="kategori"
                   class="w-full mb-3 p-2 border rounded"
                   placeholder="Kategori">

            <input type="text"
                   name="penyedia"
                   class="w-full mb-3 p-2 border rounded"
                   placeholder="Nama Penyedia">

            <textarea name="deskripsi"
                      class="w-full mb-3 p-2 border rounded"
                      placeholder="Deskripsi"></textarea>

            <div class="flex justify-end gap-2">
                <button type="button"
                        onclick="closeModal()"
                        class="border px-4 py-2 rounded">
                    Batal
                </button>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
