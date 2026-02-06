<!DOCTYPE html>
<html lang="id" class="h-full bg-black">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Invoice #{{ $order->id }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-gray-300 bg-black p-8">
  <div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-lg shadow-md border border-gray-800">
    <div class="flex justify-between items-center border-b border-gray-800 pb-6 mb-6">
      <h1 class="text-2xl font-bold text-white">Invoice Sewa Mainan</h1>
      <div class="text-gray-400">#{{ $order->id }}</div>
    </div>
    
    <div class="mb-8 grid grid-cols-2 gap-4 text-sm">
      <div>
        <div class="text-gray-500 mb-1">Nama Penyewa</div>
        <div class="font-medium text-white">{{ $order->user->nama ?? $order->user->email }}</div>
      </div>
      <div class="text-right">
        <div class="text-gray-500 mb-1">Status Order</div>
        <div class="font-medium text-white">{{ $order->status }}</div>
      </div>
      <div>
        <div class="text-gray-500 mb-1">Tanggal Mulai</div>
        <div class="font-medium text-white">{{ $order->start_date }}</div>
      </div>
      <div class="text-right">
        <div class="text-gray-500 mb-1">Tanggal Selesai</div>
        <div class="font-medium text-white">{{ $order->end_date }}</div>
      </div>
    </div>

    <table class="w-full text-left text-sm text-gray-400 mb-8">
      <thead class="bg-gray-800 text-gray-200">
        <tr>
          <th class="px-4 py-3 rounded-l-md">Item</th>
          <th class="px-4 py-3">Jenis</th>
          <th class="px-4 py-3 text-center">Qty</th>
          <th class="px-4 py-3 text-right">Harga</th>
          <th class="px-4 py-3 text-right rounded-r-md">Subtotal</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-800">
        @php $subtotal = 0; @endphp
        @foreach($order->items as $it)
          @php
            $name = $it->toy ? $it->toy->nama : ($it->rentalPackage->name ?? '');
            $jenis = $it->toy ? 'Mainan' : 'Paket';
            $itemSubtotal = $it->price * $it->quantity;
            $subtotal += $itemSubtotal;
          @endphp
          <tr>
            <td class="px-4 py-4 font-medium text-white">{{ $name }}</td>
            <td class="px-4 py-4">{{ $jenis }}</td>
            <td class="px-4 py-4 text-center">{{ $it->quantity }}</td>
            <td class="px-4 py-4 text-right">Rp {{ number_format($it->price, 0, ',', '.') }}</td>
            <td class="px-4 py-4 text-right text-white">Rp {{ number_format($itemSubtotal, 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <th colspan="4" class="px-4 py-4 text-right font-bold text-white">Total</th>
          <th class="px-4 py-4 text-right font-bold text-indigo-400 text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</th>
        </tr>
      </tfoot>
    </table>

    <div class="border-t border-gray-800 pt-6">
      <h3 class="text-lg font-medium text-white mb-4">Riwayat Pembayaran</h3>
      <ul class="space-y-3">
        @forelse($payments as $p)
          <li class="flex justify-between items-center bg-gray-800/50 px-4 py-3 rounded-md border border-gray-800">
            <div>
                <span class="text-white font-medium">{{ $p->method }}</span>
                <span class="text-gray-500 text-xs ml-2">{{ $p->paid_at ? 'pada '.$p->paid_at : '' }}</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-indigo-400 font-medium">Rp {{ number_format($p->amount, 0, ',', '.') }}</span>
                <span class="inline-flex items-center rounded-md bg-green-400/10 px-2 py-1 text-xs font-medium text-green-400 ring-1 ring-inset ring-green-400/20">{{ $p->status }}</span>
            </div>
          </li>
        @empty
          <li class="text-gray-500 italic">Belum ada pembayaran</li>
        @endforelse
      </ul>
    </div>
  </div>
</body>
</html>
