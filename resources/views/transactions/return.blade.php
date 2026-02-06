@extends('layouts.app')

@section('title', 'Proses Pengembalian')

@section('content')
<div class="space-y-6">
    <div class="border-b border-gray-800 pb-5">
        <h3 class="text-base font-semibold leading-6 text-white">Proses Pengembalian</h3>
        <p class="mt-2 text-sm text-gray-400">Proses pengembalian mainan dari penyewa.</p>
    </div>

    @if(session('error'))
        <div class="rounded-md bg-red-900/30 p-4 border border-red-800">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-300">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-gray-800 shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('admin.transactions.return.process', $transaction->id) }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label for="return_date" class="block text-sm font-medium leading-6 text-white">Tanggal Pengembalian</label>
                    <div class="mt-2">
                        <input type="date" name="return_date" id="return_date" class="block w-full rounded-md border-0 bg-gray-700 py-1.5 text-white shadow-sm ring-1 ring-inset ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" value="{{ old('return_date', \Carbon\Carbon::today()->format('Y-m-d')) }}" required>
                    </div>
                </div>

                <div>
                    <label for="condition" class="block text-sm font-medium leading-6 text-white">Kondisi Mainan</label>
                    <div class="mt-2">
                        <select name="condition" id="condition" class="block w-full rounded-md border-0 bg-gray-700 py-1.5 text-white shadow-sm ring-1 ring-inset ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" required>
                            <option value="normal" {{ old('condition')==='normal' ? 'selected' : '' }}>Normal</option>
                            <option value="rusak" {{ old('condition')==='rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-x-6">
                    <a href="{{ route('admin.transactions') }}" class="text-sm font-semibold leading-6 text-white hover:text-gray-300">Batal</a>
                    <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Proses Pengembalian</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
