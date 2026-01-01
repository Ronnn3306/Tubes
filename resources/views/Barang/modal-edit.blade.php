{{-- MODAL EDIT BARANG --}}
<div id="editModal"
     class="fixed inset-0 bg-black bg-opacity-40 hidden flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6 relative">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold">Edit Barang</h2>
            <button onclick="closeEditModal()">✕</button>
        </div>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <input type="text" name="nama_barang" id="editNama"
                       class="w-full border rounded p-2">

                <textarea id="editDeskripsi" name="deskripsi"
                          class="w-full border rounded p-2"
                          placeholder="Deskripsi"></textarea>

                <select name="kondisi" id="editKondisi"
                        class="w-full border rounded p-2">
                    <option value="Baik">Baik</option>
                    <option value="Seperti Baru">Seperti Baru</option>
                    <option value="Rusak">Rusak</option>
                </select>

                <input type="text" name="pemilik" id="editPemilik"
                       class="w-full border rounded p-2">
            </div>

            <div class="mt-4 flex justify-end gap-2">
                <button type="button" onclick="closeEditModal()">Batal</button>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
