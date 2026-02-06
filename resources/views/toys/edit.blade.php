@extends('layouts.app')

@section('title', 'Edit Mainan')

@section('content')
<div class="space-y-6">
    <div class="border-b border-gray-800 pb-5">
        <h3 class="text-base font-semibold leading-6 text-white">Edit Mainan</h3>
        <p class="mt-2 text-sm text-gray-400">Perbarui informasi mainan yang sudah ada.</p>
    </div>

    <div class="bg-gray-800 shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ Auth::user()->role === 'super_admin' ? route('super_admin.toys.update', $toy->id) : route('admin.toys.update', $toy->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                <div>
                    <label for="nama" class="block text-sm font-medium leading-6 text-white">Nama Mainan</label>
                    <div class="mt-2">
                        <input type="text" name="nama" id="nama" class="block w-full rounded-md border-0 bg-gray-700 py-1.5 text-white shadow-sm ring-1 ring-inset ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 @error('nama') ring-red-500 @enderror" value="{{ old('nama', $toy->nama) }}" required>
                    </div>
                    @error('nama')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium leading-6 text-white">Kategori</label>
                    <div class="mt-2">
                        <select name="category_id" id="category_id" class="block w-full rounded-md border-0 bg-gray-700 py-1.5 text-white shadow-sm ring-1 ring-inset ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 @error('category_id') ring-red-500 @enderror" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $toy->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('category_id')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium leading-6 text-white">Deskripsi</label>
                    <div class="mt-2">
                        <textarea name="deskripsi" id="deskripsi" rows="3" class="block w-full rounded-md border-0 bg-gray-700 py-1.5 text-white shadow-sm ring-1 ring-inset ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 @error('deskripsi') ring-red-500 @enderror">{{ old('deskripsi', $toy->deskripsi) }}</textarea>
                    </div>
                    @error('deskripsi')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                    <div class="sm:col-span-3">
                        <label for="harga_sewa" class="block text-sm font-medium leading-6 text-white">Harga Sewa (Rp)</label>
                        <div class="mt-2">
                            <input type="number" name="harga_sewa" id="harga_sewa" class="block w-full rounded-md border-0 bg-gray-700 py-1.5 text-white shadow-sm ring-1 ring-inset ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 @error('harga_sewa') ring-red-500 @enderror" value="{{ old('harga_sewa', $toy->harga_sewa) }}" min="0" required>
                        </div>
                        @error('harga_sewa')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="stok" class="block text-sm font-medium leading-6 text-white">Stok</label>
                        <div class="mt-2">
                            <input type="number" name="stok" id="stok" class="block w-full rounded-md border-0 bg-gray-700 py-1.5 text-white shadow-sm ring-1 ring-inset ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 @error('stok') ring-red-500 @enderror" value="{{ old('stok', $toy->stok) }}" min="0" required>
                        </div>
                        @error('stok')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium leading-6 text-white">Gambar Mainan</label>
                    <div class="mt-2">
                        @if($toy->image)
                            <div class="mb-4">
                                <img src="{{ asset('storage/' . $toy->image) }}" alt="{{ $toy->nama }}" class="h-32 w-32 object-cover rounded-lg border border-gray-600">
                            </div>
                        @endif
                        <input type="file" name="image" id="image" class="block w-full rounded-md border-0 bg-gray-700 py-1.5 text-white shadow-sm ring-1 ring-inset ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 @error('image') ring-red-500 @enderror" accept="image/*">
                    </div>
                    @error('image')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-x-6 border-t border-gray-700 pt-6">
                    <a href="{{ Auth::user()->role === 'super_admin' ? route('super_admin.toys') : route('admin.toys') }}" class="text-sm font-semibold leading-6 text-white hover:text-gray-300">Batal</a>
                    <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Update Mainan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
