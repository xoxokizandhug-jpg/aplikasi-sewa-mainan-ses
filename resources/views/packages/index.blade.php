@extends('layouts.app')

@section('title', 'Kelola Paket Sewa')
@section('header_title', 'Kelola Paket Sewa')
@section('header_subtitle', 'Daftar Paket')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h3 class="text-base font-semibold leading-6 text-white">Daftar Paket Sewa</h3>
        <a href="{{ Auth::user()->role === 'super_admin' ? route('super_admin.packages.create') : route('admin.packages.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Buat Paket Baru</a>
    </div>

    @if(session('success'))
    <div class="rounded-md bg-green-900/30 p-4 border border-green-800">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-check-circle text-green-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-green-300">{{ session('success') }}</p>
            </div>
        </div>
    </div>
    @endif

    <div class="bg-gray-800 shadow-sm ring-1 ring-gray-700 sm:rounded-xl">
        <div class="px-4 py-5 sm:p-6">
            <div class="flow-root">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                        <table class="min-w-full divide-y divide-gray-700">
                            <thead>
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-0">No</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Nama Paket</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Harga</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Durasi</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Isi Paket</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                        <span class="sr-only">Aksi</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @forelse($packages as $index => $package)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-300 sm:pl-0">{{ $index + 1 }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm font-medium text-white">{{ $package->name }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $package->duration_days }} Hari</td>
                                    <td class="px-3 py-4 text-sm text-gray-300">
                                        <ul class="list-disc list-inside">
                                            @foreach($package->toys as $toy)
                                                <li>{{ $toy->nama }} ({{ $toy->pivot->quantity }}x)</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                        <a href="{{ Auth::user()->role === 'super_admin' ? route('super_admin.packages.edit', $package->id) : route('admin.packages.edit', $package->id) }}" class="text-indigo-400 hover:text-indigo-300 mr-4">Edit</a>
                                        <form action="{{ Auth::user()->role === 'super_admin' ? route('super_admin.packages.destroy', $package->id) : route('admin.packages.destroy', $package->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-300">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-sm text-gray-500">Belum ada paket sewa.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
