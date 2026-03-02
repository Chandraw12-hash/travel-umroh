@extends('layouts.app')

@section('content')
<section class="pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4">
        <a href="/" class="text-blue-600 font-medium flex items-center mb-6">
            ← Kembali ke Beranda
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div class="rounded-3xl overflow-hidden shadow-2xl">
                <img src="{{ $package->image }}" class="w-full h-[500px] object-cover" alt="{{ $package->title }}">
            </div>

            <div>
                <span class="bg-blue-100 text-blue-600 px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wide">
                    {{ $package->location }}
                </span>
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mt-4 mb-6 leading-tight">
                    {{ $package->title }}
                </h1>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
                    <p class="text-gray-500 text-sm mb-1">Harga Mulai Dari</p>
                    <p class="text-3xl font-bold text-blue-600">Rp {{ number_format($package->price) }} <span class="text-sm text-gray-400 font-normal">/ Orang</span></p>
                </div>

                <div class="prose prose-lg text-gray-600 mb-10">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Deskripsi Paket</h3>
                    <p>{{ $package->description }}</p>
                </div>

                <div class="bg-slate-900 p-8 rounded-3xl text-white flex items-center justify-between">
                    <div>
                        <p class="text-slate-400 text-sm">Siap berangkat?</p>
                        <p class="text-xl font-bold">Booking Sekarang!</p>
                    </div>
                    <a href="https://wa.me/628xxxxxxx?text=Halo, saya mau pesan paket: {{ $package->title }}"
                       class="bg-green-500 hover:bg-green-600 text-white px-8 py-4 rounded-2xl font-bold transition-all transform hover:scale-105 shadow-lg">
                        Chat WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
