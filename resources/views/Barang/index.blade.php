@extends('layouts.app')

@section('title', 'Barang')

@section('content')
<div class="px-6 py-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold">Manajemen Barang</h1>

        <button onclick="openCreateModal()"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            + Tambah Barang
        </button>
    </div>

    <div class="bg-white rounded-xl shadow">
        <table class="w-full text-sm">
            <thead class="border-b">
                <tr class="text-left">
                    <th class="p-4">Nama</th>
                    <th>Kondisi</th>
                    <th>Deskripsi</th> {{-- TAMBAHAN --}}
                    <th>Pemilik</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($barangs as $barang)
                <tr class="border-b">
                    <td class="p-4">{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->kondisi }}</td>
                    <td>{{ $barang->deskripsi }}</td> {{-- TAMBAHAN --}}
                    <td>{{ $barang->pemilik }}</td>

                    <td class="text-center">
                        <div class="flex justify-center gap-3">

                            {{-- EDIT --}}
                            <button
                                onclick="openEditModal(
                                    {{ $barang->id }},
                                    '{{ $barang->nama_barang }}',
                                    '{{ $barang->kondisi }}',
                                    '{{ $barang->pemilik }}',
                                    '{{ $barang->deskripsi }}'
                                )"
                                class="text-blue-600 hover:text-blue-800">
                                ✏️
                            </button>


                            {{-- DELETE --}}
                            <form action="{{ route('barang.destroy', $barang->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin hapus barang ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 hover:text-red-800">
                                    🗑️
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@include('barang.modal-create')
@include('barang.modal-edit')
<script>
function openCreateModal() {
    document.getElementById('modal').classList.remove('hidden');
}

function closeCreateModal() {
    document.getElementById('modal').classList.add('hidden');
}
</script>

<script>
function openEditModal(id, nama, kondisi, pemilik, deskripsi) {
    const modal = document.getElementById('editModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    document.getElementById('editNama').value = nama;
    document.getElementById('editKondisi').value = kondisi;
    document.getElementById('editPemilik').value = pemilik;
    document.getElementById('editDeskripsi').value = deskripsi;

    document.getElementById('editForm').action = `/barang/${id}`;
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>

@endsection

@push('scripts')
<script>
function openEditModal(id, nama, kondisi, pemilik, deskripsi) {
    document.getElementById('editModal').classList.remove('hidden');

    document.getElementById('editNama').value = nama;
    document.getElementById('editKondisi').value = kondisi;
    document.getElementById('editPemilik').value = pemilik;
    document.getElementById('editDeskripsi').value = deskripsi;

    document.getElementById('editForm').action = `/barang/${id}`;
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}
</script>
@endpush
