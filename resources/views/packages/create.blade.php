@extends('layouts.app')

@section('title', 'Buat Paket Sewa')
@section('header_title', 'Kelola Paket Sewa')
@section('header_subtitle', 'Buat Paket Baru')

@section('content')
<div class="space-y-6">
    <div class="bg-gray-800 shadow-sm ring-1 ring-gray-700 sm:rounded-xl">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-white mb-6">Form Paket Sewa Baru</h3>
            
            <form action="{{ Auth::user()->role === 'super_admin' ? route('super_admin.packages.store') : route('admin.packages.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 gap-x-8 gap-y-8 md:grid-cols-2">
                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium leading-6 text-white">Nama Paket</label>
                            <div class="mt-2">
                                <input type="text" name="name" id="name" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 @error('name') ring-red-500 @enderror" value="{{ old('name') }}" required>
                            </div>
                            @error('name')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium leading-6 text-white">Deskripsi</label>
                            <div class="mt-2">
                                <textarea name="description" id="description" rows="3" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 @error('description') ring-red-500 @enderror">{{ old('description') }}</textarea>
                            </div>
                            @error('description')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="price" class="block text-sm font-medium leading-6 text-white">Harga Paket (Rp)</label>
                                <div class="mt-2">
                                    <input type="number" name="price" id="price" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 @error('price') ring-red-500 @enderror" value="{{ old('price') }}" min="0" required>
                                </div>
                                @error('price')
                                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="duration_days" class="block text-sm font-medium leading-6 text-white">Durasi (Hari)</label>
                                <div class="mt-2">
                                    <input type="number" name="duration_days" id="duration_days" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 @error('duration_days') ring-red-500 @enderror" value="{{ old('duration_days', 7) }}" min="1" required>
                                </div>
                                @error('duration_days')
                                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium leading-6 text-white mb-2">Pilih Mainan untuk Paket</label>
                        <div class="border border-gray-700 rounded-md bg-gray-900/50 p-4 max-h-[400px] overflow-y-auto custom-scrollbar">
                            @if($toys->isEmpty())
                                <p class="text-gray-500 text-center py-4">Belum ada mainan tersedia.</p>
                            @else
                                <div class="space-y-4">
                                    <div class="grid grid-cols-12 gap-2 text-xs font-medium text-gray-400 uppercase tracking-wider border-b border-gray-700 pb-2 mb-2">
                                        <div class="col-span-1 text-center">#</div>
                                        <div class="col-span-8">Mainan</div>
                                        <div class="col-span-3">Qty</div>
                                    </div>
                                    
                                    @foreach($toys as $toy)
                                    <div class="grid grid-cols-12 gap-2 items-center">
                                        <div class="col-span-1 text-center">
                                            <input type="checkbox" name="toys[]" value="{{ $toy->id }}" id="toy_{{ $toy->id }}" class="toy-checkbox h-4 w-4 rounded border-gray-600 bg-gray-700 text-indigo-600 focus:ring-indigo-600 focus:ring-offset-gray-900" {{ in_array($toy->id, old('toys', [])) ? 'checked' : '' }}>
                                        </div>
                                        <div class="col-span-8">
                                            <label for="toy_{{ $toy->id }}" class="block text-sm font-medium text-white cursor-pointer">
                                                {{ $toy->nama }}
                                                <span class="block text-xs text-gray-500 font-normal">{{ $toy->category->name ?? '-' }} (Stok: {{ $toy->stok }})</span>
                                            </label>
                                        </div>
                                        <div class="col-span-3">
                                            <input type="number" name="quantities[{{ $toy->id }}]" class="toy-qty block w-full rounded-md border-0 bg-gray-700 py-1 text-white text-xs shadow-sm ring-1 ring-inset ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed" value="{{ old('quantities.'.$toy->id, 1) }}" min="1" max="{{ $toy->stok }}" {{ in_array($toy->id, old('toys', [])) ? '' : 'disabled' }}>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        @error('toys')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-end gap-x-6">
                    <a href="{{ Auth::user()->role === 'super_admin' ? route('super_admin.packages') : route('admin.packages') }}" class="text-sm font-semibold leading-6 text-white hover:text-gray-300">Batal</a>
                    <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Simpan Paket</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Simple vanilla JS implementation instead of jQuery dependency if possible, but keeping logic same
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
@endpush
