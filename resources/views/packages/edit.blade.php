@extends('layouts.app')

@section('title', 'Edit Paket Sewa')
@section('header_title', 'Kelola Paket Sewa')
@section('header_subtitle', 'Edit Paket')

@section('content')
<div class="flex justify-center">
    <div class="w-full lg:w-10/12">
        <div class="bg-gray-800 shadow-sm ring-1 ring-gray-700 sm:rounded-xl">
            <div class="border-b border-gray-700 px-4 py-5 sm:px-6">
                <h3 class="text-base font-semibold leading-6 text-white">Form Edit Paket Sewa</h3>
            </div>
            <div class="px-4 py-5 sm:p-6">
                <form action="{{ route('admin.packages.update', $package->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-x-8 gap-y-8 md:grid-cols-2">
                        <div class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-medium leading-6 text-white">Nama Paket</label>
                                <div class="mt-2">
                                    <input type="text" name="name" id="name" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 @error('name') ring-red-500 @enderror" value="{{ old('name', $package->name) }}" required>
                                </div>
                                @error('name')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium leading-6 text-white">Deskripsi</label>
                                <div class="mt-2">
                                    <textarea name="description" id="description" rows="3" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 @error('description') ring-red-500 @enderror">{{ old('description', $package->description) }}</textarea>
                                </div>
                                @error('description')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2">
                                <div>
                                    <label for="price" class="block text-sm font-medium leading-6 text-white">Harga Paket (Rp)</label>
                                    <div class="mt-2">
                                        <input type="number" name="price" id="price" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 @error('price') ring-red-500 @enderror" value="{{ old('price', $package->price) }}" min="0" required>
                                    </div>
                                    @error('price')
                                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="duration_days" class="block text-sm font-medium leading-6 text-white">Durasi (Hari)</label>
                                    <div class="mt-2">
                                        <input type="number" name="duration_days" id="duration_days" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 @error('duration_days') ring-red-500 @enderror" value="{{ old('duration_days', $package->duration_days) }}" min="1" required>
                                    </div>
                                    @error('duration_days')
                                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium leading-6 text-white mb-2">Pilih Mainan untuk Paket</label>
                            <div class="rounded-md border border-gray-700 bg-gray-900/50 p-4" style="max-height: 400px; overflow-y: auto;">
                                @if($toys->isEmpty())
                                    <p class="text-gray-400 text-center text-sm">Belum ada mainan tersedia.</p>
                                @else
                                    <div class="flow-root">
                                        <ul role="list" class="-my-4 divide-y divide-gray-700">
                                            @foreach($toys as $toy)
                                            @php
                                                $isChecked = $package->toys->contains($toy->id);
                                                $currentQty = $isChecked ? $package->toys->find($toy->id)->pivot->quantity : 1;
                                            @endphp
                                            <li class="flex items-center justify-between py-4">
                                                <div class="flex items-start gap-3">
                                                    <div class="flex h-6 items-center">
                                                        <input id="toy_{{ $toy->id }}" name="toys[]" value="{{ $toy->id }}" type="checkbox" class="toy-checkbox h-4 w-4 rounded border-gray-600 bg-gray-800 text-indigo-600 focus:ring-indigo-600 focus:ring-offset-gray-900" {{ $isChecked ? 'checked' : '' }}>
                                                    </div>
                                                    <div class="text-sm leading-6">
                                                        <label for="toy_{{ $toy->id }}" class="font-medium text-white">{{ $toy->nama }}</label>
                                                        <p class="text-gray-400">{{ $toy->category->name ?? '-' }} (Stok: {{ $toy->stok }})</p>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <input type="number" name="quantities[{{ $toy->id }}]" class="block w-20 rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 disabled:opacity-50" value="{{ $currentQty }}" min="1" max="{{ $toy->stok }}" {{ $isChecked ? '' : 'disabled' }}>
                                                </div>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                            @error('toys')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end gap-x-6">
                        <a href="{{ Auth::user()->role === 'super_admin' ? route('super_admin.packages') : route('admin.packages') }}" class="text-sm font-semibold leading-6 text-white hover:text-gray-300">Batal</a>
                        <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Update Paket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.toy-checkbox');
        
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const toyId = this.value;
                const qtyInput = document.querySelector(`input[name="quantities[${toyId}]"]`);
                
                if (qtyInput) {
                    qtyInput.disabled = !this.checked;
                }
            });
        });
    });
</script>
@endsection
