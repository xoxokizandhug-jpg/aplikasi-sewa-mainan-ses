@extends('layouts.app')

@section('title', 'Pembayaran Order')
@section('header_title', 'Pembayaran Order')
@section('header_subtitle', 'Transfer Bank')

@section('content')
<div class="flex justify-center">
  <div class="w-full lg:w-8/12">
    <div class="bg-gray-800 shadow-sm ring-1 ring-gray-700 sm:rounded-xl">
      <div class="px-4 py-5 sm:p-6">
        <h3 class="text-base font-semibold leading-6 text-white mb-4">Instruksi Transfer Bank</h3>
        <div class="rounded-md bg-gray-900 p-4 ring-1 ring-inset ring-gray-700 mb-6">
          <ul class="space-y-2 text-sm text-gray-300">
            <li class="flex justify-between"><span class="text-gray-400">Bank:</span> <span class="text-white font-medium">BCA</span></li>
            <li class="flex justify-between"><span class="text-gray-400">No. Rekening:</span> <span class="text-white font-medium">123-456-7890</span></li>
            <li class="flex justify-between"><span class="text-gray-400">Nama:</span> <span class="text-white font-medium">Aplikasi Sewa Mainan</span></li>
            <li class="flex justify-between border-t border-gray-700 pt-2 mt-2">
                <span class="text-gray-400">Total Dibayar:</span> 
                <span class="text-lg font-bold text-indigo-400">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </li>
            <li class="flex justify-between"><span class="text-gray-400">Kode Order:</span> <span class="text-white font-medium">#{{ $order->id }}</span></li>
          </ul>
        </div>

        <form action="{{ route('user.orders.pay.store', $order->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="space-y-6">
            <div>
              <label class="block text-sm font-medium leading-6 text-white">Jumlah Transfer (Rp)</label>
              <div class="mt-2">
                <input type="number" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-gray-400 shadow-sm ring-1 ring-inset ring-white/10 sm:text-sm sm:leading-6 cursor-not-allowed" name="amount" value="{{ $order->total_price }}" readonly>
              </div>
              <p class="mt-2 text-xs text-gray-400">Nominal otomatis sesuai total tagihan.</p>
            </div>
            
            <div>
              <label class="block text-sm font-medium leading-6 text-white">Nomor Referensi/No. Resi</label>
              <div class="mt-2">
                <input type="text" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 @error('reference') ring-red-500 @enderror" name="reference" value="{{ old('reference') }}" placeholder="Opsional">
              </div>
              @error('reference')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror
            </div>

            <div>
              <label class="block text-sm font-medium leading-6 text-white">Bukti Transfer (jpg/png/pdf)</label>
              <div class="mt-2">
                <input type="file" class="block w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 @error('proof') ring-red-500 @enderror" name="proof" accept=".jpg,.jpeg,.png,.pdf">
              </div>
              @error('proof')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror
            </div>
          </div>

          <div class="mt-8 flex items-center justify-between">
            <a href="{{ route('user.orders') }}" class="text-sm font-semibold leading-6 text-white hover:text-gray-300">Kembali</a>
            <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Kirim Pembayaran</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
