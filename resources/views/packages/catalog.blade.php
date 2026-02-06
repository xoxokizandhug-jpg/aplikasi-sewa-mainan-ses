@extends('layouts.app')

@section('title', 'Katalog Paket Sewa')
@section('header_title', 'Paket Sewa')
@section('header_subtitle', 'Pilih Paket Hemat')

@section('content')
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @forelse($packages as $package)
    <div class="flex flex-col overflow-hidden rounded-xl bg-gray-800 shadow-sm ring-1 ring-gray-700 transition duration-300 hover:ring-indigo-500 hover:shadow-md hover:shadow-indigo-500/20">
        <div class="bg-indigo-600 px-4 py-3 sm:px-6">
            <h3 class="text-base font-semibold leading-6 text-white">{{ $package->name }}</h3>
        </div>
        <div class="flex flex-1 flex-col p-6">
            <p class="text-sm text-gray-300 mb-4">{{ $package->description }}</p>
            <div class="mb-6">
                <span class="text-3xl font-bold tracking-tight text-white">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                <span class="text-sm font-semibold leading-6 text-gray-400">/ {{ $package->duration_days }} Hari</span>
            </div>
            
            <div class="mb-6 flex-1">
                <h4 class="text-sm font-medium text-white mb-3">Isi Paket:</h4>
                <ul role="list" class="space-y-3">
                    @foreach($package->toys as $toy)
                        <li class="flex gap-x-3 text-sm text-gray-300">
                            <i class="fas fa-check text-indigo-400 h-5 w-5 flex-none" aria-hidden="true"></i>
                            <span>{{ $toy->nama }} ({{ $toy->pivot->quantity }}x)</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <form action="{{ route('user.cart.add.package', $package->id) }}" method="POST" class="mt-auto">
                @csrf
                <button type="submit" class="block w-full rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Tambah Paket ke Keranjang</button>
            </form>
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <div class="rounded-md bg-blue-400/10 p-4 ring-1 ring-inset ring-blue-400/20 text-center">
            <p class="text-sm font-medium text-blue-400">Belum ada paket sewa yang tersedia saat ini.</p>
        </div>
    </div>
    @endforelse
</div>
@endsection
