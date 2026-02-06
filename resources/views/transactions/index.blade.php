@extends('layouts.app')

@section('title', 'Daftar Transaksi')

@section('content')
<div class="space-y-6">
    <div class="border-b border-gray-800 pb-5">
        <h3 class="text-base font-semibold leading-6 text-white">Daftar Transaksi Peminjaman</h3>
        <p class="mt-2 text-sm text-gray-400">Kelola semua transaksi peminjaman mainan.</p>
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

    <div class="bg-gray-800 shadow-sm ring-1 ring-white/5 sm:rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-900">
                    <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6">No</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Penyewa</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Mainan</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Tanggal Sewa</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Tanggal Kembali</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Status</th>
                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                            <span class="sr-only">Aksi</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700 bg-gray-800">
                    @forelse($transactions as $index => $transaction)
                    <tr class="hover:bg-gray-700/50 transition-colors">
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-white sm:pl-6">{{ $index + 1 }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $transaction->user->name ?? 'User Terhapus' }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $transaction->toy->nama ?? 'Mainan Terhapus' }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ \Carbon\Carbon::parse($transaction->tanggal_sewa)->format('d M Y') }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">
                            @if($transaction->tanggal_kembali)
                                {{ \Carbon\Carbon::parse($transaction->tanggal_kembali)->format('d M Y') }}
                            @else
                                <span class="text-gray-500">-</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">
                            @if($transaction->status == 'sewa')
                                <span class="inline-flex items-center rounded-md bg-yellow-400/10 px-2 py-1 text-xs font-medium text-yellow-500 ring-1 ring-inset ring-yellow-400/20">Sedang Disewa</span>
                            @elseif($transaction->status == 'kembali')
                                <span class="inline-flex items-center rounded-md bg-green-400/10 px-2 py-1 text-xs font-medium text-green-400 ring-1 ring-inset ring-green-400/20">Dikembalikan</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-gray-400/10 px-2 py-1 text-xs font-medium text-gray-400 ring-1 ring-inset ring-gray-400/20">{{ ucfirst($transaction->status) }}</span>
                            @endif
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                            @if($transaction->status == 'sewa')
                                <a href="{{ route('admin.transactions.return.form', $transaction->id) }}" class="text-indigo-400 hover:text-indigo-300 bg-indigo-900/20 px-3 py-1.5 rounded-md transition-colors">
                                    <i class="fas fa-undo mr-1"></i> Proses Pengembalian
                                </a>
                            @else
                                <span class="text-gray-500 cursor-not-allowed px-3 py-1.5">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-3 py-8 text-center text-sm text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-exchange-alt text-gray-600 text-3xl mb-2"></i>
                                <p>Belum ada transaksi.</p>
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
