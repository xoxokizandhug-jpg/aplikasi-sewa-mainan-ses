@extends('layouts.app')

@section('title', 'Laporan Keuangan')
@section('header_title', 'Laporan Keuangan')
@section('header_subtitle', 'Pembayaran terverifikasi')

@section('styles')
<style>
@media print {
  .btn, form, .card-header a { display: none !important; }
  .sidebar, .navbar { display: none !important; }
  .main-content { margin: 0 !important; padding: 0 !important; }
  .card { border: none !important; shadow: none !important; background: white !important; color: black !important; }
  body { background: white !important; color: black !important; }
  * { color: black !important; }
}
</style>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h3 class="text-base font-semibold leading-6 text-white">Laporan Keuangan</h3>
        <a href="{{ route(str_starts_with(Route::currentRouteName(), 'admin') ? 'admin.reports.rentals' : 'super_admin.reports.rentals') }}" class="rounded-md bg-white/10 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-white/20">Laporan Penyewaan</a>
    </div>

    <div class="bg-gray-800 shadow-sm ring-1 ring-gray-700 sm:rounded-xl md:col-span-2">
        <div class="px-4 py-5 sm:p-6">
            <form method="GET" class="grid grid-cols-1 gap-y-6 sm:grid-cols-4 sm:gap-x-4 mb-6">
                <div>
                    <label for="start" class="block text-sm font-medium leading-6 text-white">Dari Tanggal</label>
                    <div class="mt-2">
                        <input type="date" name="start" id="start" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6" value="{{ request('start', \Carbon\Carbon::parse($start)->format('Y-m-d')) }}">
                    </div>
                </div>
                <div>
                    <label for="end" class="block text-sm font-medium leading-6 text-white">Sampai Tanggal</label>
                    <div class="mt-2">
                        <input type="date" name="end" id="end" class="block w-full rounded-md border-0 bg-white/5 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6" value="{{ request('end', \Carbon\Carbon::parse($end)->format('Y-m-d')) }}">
                    </div>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Filter</button>
                </div>
                <div class="flex items-end justify-end gap-2 sm:col-start-4">
                    <a href="{{ route(str_starts_with(Route::currentRouteName(), 'admin') ? 'admin.reports.finance.export_pdf' : 'super_admin.reports.finance.export_pdf', request()->all()) }}" class="rounded-md bg-red-500/10 px-3 py-2 text-sm font-semibold text-red-400 shadow-sm hover:bg-red-500/20 ring-1 ring-inset ring-red-500/20"><i class="fas fa-file-pdf mr-2"></i> PDF</a>
                    <a href="{{ route(str_starts_with(Route::currentRouteName(), 'admin') ? 'admin.reports.finance.export' : 'super_admin.reports.finance.export', request()->all()) }}" class="rounded-md bg-green-500/10 px-3 py-2 text-sm font-semibold text-green-400 shadow-sm hover:bg-green-500/20 ring-1 ring-inset ring-green-500/20"><i class="fas fa-file-excel mr-2"></i> Excel</a>
                </div>
            </form>

            <div class="mb-6 rounded-md bg-green-400/10 p-4 ring-1 ring-inset ring-green-400/20">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-coins text-green-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-green-400">Total Pendapatan</h3>
                        <div class="mt-2 text-2xl font-semibold text-green-400">Rp {{ number_format($total, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flow-root">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                        <table class="min-w-full divide-y divide-gray-700">
                            <thead>
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-0">Waktu</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Order</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">User</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Metode</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Jumlah</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @foreach($payments as $p)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-300 sm:pl-0">{{ \Carbon\Carbon::parse($p->created_at)->format('d M Y H:i') }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">#{{ $p->order_id }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $p->user->name ?? $p->user->email ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ ucfirst(str_replace('_', ' ', $p->method)) }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <span class="inline-flex items-center rounded-md bg-green-400/10 px-2 py-1 text-xs font-medium text-green-400 ring-1 ring-inset ring-green-400/20">{{ $p->status }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
