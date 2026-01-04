@extends('layout.main')

@section('title', 'Daftar Obat')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Persediaan Obat</h1>
        <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded shadow transition">
            + Tambah Obat
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-200 text-gray-700 uppercase text-sm">
                    <th class="p-3 border-b">Nama Obat</th>
                    <th class="p-3 border-b">Kategori</th>
                    <th class="p-3 border-b text-center">Stok</th>
                    <th class="p-3 border-b text-center">Status</th>
                </tr>
            </thead>
            <tbody class="text-gray-600">
                @foreach($data_obat as $obat)
                <tr class="hover:bg-gray-50 transition border-b">
                    <td class="p-3 font-medium text-gray-800">{{ $obat['nama'] }}</td>
                    <td class="p-3">{{ $obat['kategori'] }}</td>
                    <td class="p-3 text-center">{{ $obat['stok'] }}</td>
                    <td class="p-3 text-center">
                        @if($obat['stok'] < 30)
                            <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs font-bold uppercase">
                                Stok Menipis
                            </span>
                        @else
                            <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-bold uppercase">
                                Aman
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection