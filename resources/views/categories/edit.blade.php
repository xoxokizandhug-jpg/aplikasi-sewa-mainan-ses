@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="space-y-6">
    <div class="border-b border-gray-800 pb-5">
        <h3 class="text-base font-semibold leading-6 text-white">Edit Kategori</h3>
        <p class="mt-2 text-sm text-gray-400">Perbarui informasi kategori mainan.</p>
    </div>

    <div class="bg-gray-800 shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="name" class="block text-sm font-medium leading-6 text-white">Nama Kategori</label>
                    <div class="mt-2">
                        <input type="text" name="name" id="name" class="block w-full rounded-md border-0 bg-gray-700 py-1.5 text-white shadow-sm ring-1 ring-inset ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 @error('name') ring-red-500 @enderror" value="{{ old('name', $category->name) }}" required>
                    </div>
                    @error('name')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium leading-6 text-white">Deskripsi</label>
                    <div class="mt-2">
                        <textarea name="description" id="description" rows="3" class="block w-full rounded-md border-0 bg-gray-700 py-1.5 text-white shadow-sm ring-1 ring-inset ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 @error('description') ring-red-500 @enderror">{{ old('description', $category->description) }}</textarea>
                    </div>
                    @error('description')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-x-6">
                    <a href="{{ route('admin.categories') }}" class="text-sm font-semibold leading-6 text-white hover:text-gray-300">Batal</a>
                    <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
