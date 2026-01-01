@extends('layouts.app')

@section('title', 'Barang')

@section('content')
<div class="px-6 py-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold">Manajemen Barang</h1>

        <button onclick="openModal()"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            + Tambah Barang
        </button>
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-xl shadow">
        <table class="w-full text-sm">
            <thead class="border-b">
                <tr class="text-left">
                    <th class="p-4">Nama</th>
                    <th>Kondisi</th>
                    <th>Pemilik</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangs as $barang)
                <tr class="border-b">
                    <td class="p-4">{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->kondisi }}</td>
                    <td>{{ $barang->pemilik }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@include('barang.modal-create')
@endsection
