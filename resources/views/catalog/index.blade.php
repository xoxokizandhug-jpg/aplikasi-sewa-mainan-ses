@extends('layouts.app')

@section('title', 'Katalog Mainan')

@section('content')
<div class="space-y-6">
    <!-- Search Section -->
    <div class="bg-gray-800 rounded-lg shadow border border-gray-700 p-4">
        <form action="{{ route('user.rent') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-grow">
                <input type="text" name="search" class="w-full rounded-md border-0 bg-gray-700 py-2 text-white shadow-sm ring-1 ring-inset ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6" placeholder="Cari nama mainan atau kategori..." value="{{ request('search') }}">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('user.rent') }}" class="inline-flex justify-center rounded-md bg-gray-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-600">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Toys Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($toys as $toy)
        <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 flex flex-col h-full overflow-hidden hover:border-indigo-500 transition-colors duration-200">
            <!-- Image -->
            <div class="h-48 bg-gray-700 w-full relative">
                @if($toy->image)
                    <img src="{{ asset('storage/' . $toy->image) }}" class="w-full h-full object-cover" alt="{{ $toy->nama }}">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-500">
                        <i class="fas fa-image fa-3x"></i>
                    </div>
                @endif
                
                @if($toy->stok <= 0)
                    <div class="absolute inset-0 bg-black/60 flex items-center justify-center">
                        <span class="px-3 py-1 bg-red-600 text-white text-sm font-bold rounded-full transform -rotate-12 border-2 border-white">STOK HABIS</span>
                    </div>
                @endif
            </div>

            <!-- Content -->
            <div class="p-5 flex flex-col flex-grow">
                <div class="flex justify-between items-start mb-2">
                    <h5 class="text-xl font-bold text-white tracking-tight">{{ $toy->nama }}</h5>
                </div>
                
                <div class="mb-4">
                    <span class="inline-flex items-center rounded-md bg-gray-700 px-2 py-1 text-xs font-medium text-gray-300 ring-1 ring-inset ring-gray-600">
                        {{ optional($toy->category)->name ?? 'Tanpa Kategori' }}
                    </span>
                </div>

                <p class="text-gray-400 text-sm mb-4 flex-grow line-clamp-3">{{ Str::limit($toy->deskripsi, 100) }}</p>
                
                <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-700">
                    <span class="text-lg font-bold text-indigo-400">Rp {{ number_format($toy->harga_sewa, 0, ',', '.') }}</span>
                    @if($toy->stok > 0)
                        <span class="inline-flex items-center rounded-full bg-green-900/50 px-2 py-1 text-xs font-medium text-green-400 ring-1 ring-inset ring-green-600/20">Stok: {{ $toy->stok }}</span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-red-900/50 px-2 py-1 text-xs font-medium text-red-400 ring-1 ring-inset ring-red-600/20">Stok Habis</span>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-gray-900/50 p-4 border-t border-gray-700">
                <div class="grid grid-cols-2 gap-3">
                    @if($toy->stok > 0)
                        <form action="{{ route('user.rent.process', $toy->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full rounded-md bg-transparent border border-indigo-600 px-3 py-2 text-sm font-semibold text-indigo-400 shadow-sm hover:bg-indigo-600 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-colors" onclick="return confirm('Apakah Anda yakin ingin menyewa mainan ini?')">
                                Sewa
                            </button>
                        </form>
                        <form action="{{ route('user.cart.add.toy', $toy->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-colors">
                                <i class="fas fa-cart-plus mr-1"></i> Keranjang
                            </button>
                        </form>
                    @else
                        <button class="col-span-2 w-full rounded-md bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-400 cursor-not-allowed" disabled>
                            Tidak Tersedia
                        </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="rounded-md bg-blue-900/30 p-4 border border-blue-800 text-center">
                <div class="flex flex-col items-center justify-center">
                    <i class="fas fa-search text-blue-400 text-4xl mb-3"></i>
                    <h3 class="text-lg font-medium text-blue-300">Tidak ada mainan yang ditemukan</h3>
                    <p class="text-blue-400 mt-1">Coba kata kunci lain atau reset pencarian.</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
