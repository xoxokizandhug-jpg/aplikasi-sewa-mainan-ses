@extends('layouts.app')

@section('title', 'Atur Pengiriman')
@section('header_title', 'Atur Pengiriman')
@section('header_subtitle', 'Alamat & Jadwal')

@section('content')
<div class="flex justify-center">
  <div class="w-full lg:w-8/12">
    <div class="bg-gray-800 shadow-sm ring-1 ring-gray-700 sm:rounded-xl">
      <div class="px-4 py-5 sm:p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-base font-semibold leading-6 text-white">Order #{{ $order->id }}</h3>
                <p class="text-sm text-gray-400">Lengkapi data pengiriman Anda</p>
            </div>
            <span class="inline-flex items-center rounded-md bg-blue-400/10 px-2 py-1 text-xs font-medium text-blue-400 ring-1 ring-inset ring-blue-400/20">{{ $order->status }}</span>
        </div>

        <div class="rounded-md bg-gray-900 p-4 ring-1 ring-inset ring-gray-700 mb-6">
            <p class="text-sm text-gray-300">Total Tagihan: <strong class="text-white">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></p>
        </div>

        <form action="{{ route('user.orders.shipping.store', $order->id) }}" method="POST">
          @csrf
          <div class="space-y-6">
            <div>
              <label class="block text-sm font-medium leading-6 text-white">Alamat Pengiriman</label>
              <div class="mt-2">
                <textarea name="address" rows="4" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 @error('address') ring-red-500 @enderror" required>{{ old('address', $shipping->address ?? '') }}</textarea>
              </div>
              @error('address')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror
            </div>

            <div>
              <label class="block text-sm font-medium leading-6 text-white">Jadwal Pengiriman</label>
              <div class="mt-2">
                <input type="datetime-local" name="schedule_at" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 @error('schedule_at') ring-red-500 @enderror" value="{{ old('schedule_at', optional($shipping->schedule_at)->format('Y-m-d\\TH:i')) }}" required>
              </div>
              @error('schedule_at')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror
            </div>
          </div>

          <div class="mt-8 flex items-center justify-between">
            <a href="{{ route('user.orders') }}" class="text-sm font-semibold leading-6 text-white hover:text-gray-300">Kembali</a>
            <button class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Simpan Pengiriman</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
