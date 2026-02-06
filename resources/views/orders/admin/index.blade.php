@extends('layouts.app')

@section('title', 'Kelola Orders')

@section('content')
<div class="space-y-6">
    <div class="border-b border-gray-800 pb-5">
        <h3 class="text-base font-semibold leading-6 text-white">Kelola Orders</h3>
        <p class="mt-2 text-sm text-gray-400">Kelola dan perbarui status pesanan sewa.</p>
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
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6">#</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">User</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Tanggal Mulai</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Tanggal Selesai</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Total</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Status</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Invoice</th>
                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                            <span class="sr-only">Aksi</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700 bg-gray-800">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-700/50 transition-colors">
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-white sm:pl-6">#{{ $order->id }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $order->user->name ?? $order->user->email }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ \Carbon\Carbon::parse($order->start_date)->format('d M Y') }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ \Carbon\Carbon::parse($order->end_date)->format('d M Y') }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                            <span class="inline-flex items-center rounded-md bg-blue-400/10 px-2 py-1 text-xs font-medium text-blue-400 ring-1 ring-inset ring-blue-400/20">{{ $order->status }}</span>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                            <a href="{{ route('user.orders.invoice', $order->id) }}" class="text-gray-300 hover:text-white bg-gray-700 hover:bg-gray-600 px-3 py-1.5 rounded-md transition-colors text-xs">Unduh</a>
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="flex gap-2 items-center justify-end">
                                @csrf
                                @method('PUT')
                                <select name="status" class="block w-full max-w-[150px] rounded-md border-0 bg-gray-700 py-1.5 text-white shadow-sm ring-1 ring-inset ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-xs sm:leading-6" required>
                                    @foreach($statuses as $st)
                                        <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded-md bg-indigo-600 px-2.5 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Update</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-3 py-8 text-center text-sm text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-gray-600 text-3xl mb-2"></i>
                                <p>Belum ada order.</p>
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
