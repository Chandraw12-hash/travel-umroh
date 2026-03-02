@extends('layouts.app')

@section('content')
<div class="pt-24 pb-12 max-w-7xl mx-auto px-4">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Manage Packages</h1>
        <a href="{{ route('admin.packages.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold">
            + Tambah Paket
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-4 border-b">Gambar</th>
                    <th class="p-4 border-b">Judul</th>
                    <th class="p-4 border-b">Lokasi</th>
                    <th class="p-4 border-b">Harga</th>
                    <th class="p-4 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($packages as $pkg)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 border-b">
                        <img src="{{ $pkg->image }}" class="w-20 h-12 object-cover rounded">
                    </td>
                    <td class="p-4 border-b font-medium">{{ $pkg->title }}</td>
                    <td class="p-4 border-b">{{ $pkg->location }}</td>
                    <td class="p-4 border-b text-blue-600 font-bold">Rp {{ number_format($pkg->price) }}</td>
                    <td class="p-4 border-b text-sm">
                        <button class="text-yellow-600 mr-2">Edit</button>
                        <button class="text-red-600">Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
