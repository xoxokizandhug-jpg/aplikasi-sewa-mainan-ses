@extends('layouts.app')

@section('title', 'Kelola Mainan')

@section('content')
<div class="space-y-6">
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h3 class="text-base font-semibold leading-6 text-white">Daftar Mainan</h3>
            <p class="mt-2 text-sm text-gray-400">Kelola semua mainan yang tersedia untuk disewakan.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <a href="{{ route('admin.toys.create') }}" class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Tambah Mainan
            </a>
        </div>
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

    <div class="bg-gray-800 shadow-sm ring-1 ring-white/5 sm:rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-900">
                    <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6">No</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Gambar</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Nama Mainan</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Kategori</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Harga Sewa</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Stok</th>
                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                            <span class="sr-only">Aksi</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700 bg-gray-800">
                    @forelse($toys as $index => $toy)
                    <tr class="hover:bg-gray-700/50 transition-colors">
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-white sm:pl-6">{{ $index + 1 }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">
                            @if($toy->image)
                                <img src="{{ asset('storage/' . $toy->image) }}" alt="{{ $toy->nama }}" class="h-12 w-12 rounded-lg object-cover bg-gray-700">
                            @else
                                <div class="h-12 w-12 rounded-lg bg-gray-700 flex items-center justify-center text-gray-500">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $toy->nama }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">
                            <span class="inline-flex items-center rounded-md bg-gray-700 px-2 py-1 text-xs font-medium text-gray-300 ring-1 ring-inset ring-gray-600">
                                {{ $toy->category->name ?? '-' }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">Rp {{ number_format($toy->harga_sewa, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">
                            @if($toy->stok > 0)
                                <span class="inline-flex items-center rounded-md bg-green-400/10 px-2 py-1 text-xs font-medium text-green-400 ring-1 ring-inset ring-green-400/20">{{ $toy->stok }}</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-red-400/10 px-2 py-1 text-xs font-medium text-red-400 ring-1 ring-inset ring-red-400/20">Habis</span>
                            @endif
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                            <div class="flex justify-end gap-2">
                                <a href="{{ Auth::user()->role === 'super_admin' ? route('super_admin.toys.edit', $toy->id) : route('admin.toys.edit', $toy->id) }}" class="text-indigo-400 hover:text-indigo-300 bg-indigo-900/20 px-3 py-1.5 rounded-md transition-colors">Edit</a>
                                <form action="{{ Auth::user()->role === 'super_admin' ? route('super_admin.toys.destroy', $toy->id) : route('admin.toys.destroy', $toy->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus mainan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 bg-red-900/20 px-3 py-1.5 rounded-md transition-colors">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-3 py-8 text-center text-sm text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-box-open text-gray-600 text-3xl mb-2"></i>
                                <p>Belum ada data mainan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
