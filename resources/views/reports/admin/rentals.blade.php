@extends('layouts.app')

@section('title', 'Laporan Penyewaan')
@section('header_title', 'Laporan Penyewaan')
@section('header_subtitle', 'Aktivitas sewa & pengembalian')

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
        <h3 class="text-base font-semibold leading-6 text-white">Laporan Penyewaan</h3>
        <a href="{{ route(str_starts_with(Route::currentRouteName(), 'admin') ? 'admin.reports.finance' : 'super_admin.reports.finance') }}" class="rounded-md bg-white/10 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-white/20">Laporan Keuangan</a>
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
                    <a href="{{ route(str_starts_with(Route::currentRouteName(), 'admin') ? 'admin.reports.rentals.export_pdf' : 'super_admin.reports.rentals.export_pdf', request()->all()) }}" class="rounded-md bg-red-500/10 px-3 py-2 text-sm font-semibold text-red-400 shadow-sm hover:bg-red-500/20 ring-1 ring-inset ring-red-500/20"><i class="fas fa-file-pdf mr-2"></i> PDF</a>
                    <a href="{{ route(str_starts_with(Route::currentRouteName(), 'admin') ? 'admin.reports.rentals.export' : 'super_admin.reports.rentals.export', request()->all()) }}" class="rounded-md bg-green-500/10 px-3 py-2 text-sm font-semibold text-green-400 shadow-sm hover:bg-green-500/20 ring-1 ring-inset ring-green-500/20"><i class="fas fa-file-excel mr-2"></i> Excel</a>
                </div>
            </form>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 mb-6">
                <div class="overflow-hidden rounded-lg bg-gray-900 px-4 py-5 shadow sm:p-6 ring-1 ring-inset ring-gray-700">
                    <dt class="truncate text-sm font-medium text-gray-400">Total Sewa</dt>
                    <dd class="mt-1 text-3xl font-semibold tracking-tight text-white">{{ $rentCount }}</dd>
                </div>
                <div class="overflow-hidden rounded-lg bg-gray-900 px-4 py-5 shadow sm:p-6 ring-1 ring-inset ring-gray-700">
                    <dt class="truncate text-sm font-medium text-gray-400">Total Kembali</dt>
                    <dd class="mt-1 text-3xl font-semibold tracking-tight text-white">{{ $returnCount }}</dd>
                </div>
                <div class="overflow-hidden rounded-lg bg-gray-900 px-4 py-5 shadow sm:p-6 ring-1 ring-inset ring-gray-700">
                    <dt class="truncate text-sm font-medium text-gray-400">Total Denda</dt>
                    <dd class="mt-1 text-3xl font-semibold tracking-tight text-white">Rp {{ number_format($penaltyTotal, 0, ',', '.') }}</dd>
                </div>
            </div>

            <div class="mt-8 flow-root">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                        <table class="min-w-full divide-y divide-gray-700">
                            <thead>
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-0">Waktu Sewa</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">User</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Mainan</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Status</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Jatuh Tempo</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Tgl Kembali</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Denda</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Order</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @foreach($transactions as $t)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-300 sm:pl-0">{{ \Carbon\Carbon::parse($t->tanggal_sewa)->format('d M Y H:i') }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $t->user->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $t->toy->nama ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $t->status === 'kembali' ? 'bg-green-400/10 text-green-400 ring-green-400/20' : 'bg-yellow-400/10 text-yellow-500 ring-yellow-400/20' }}">
                                            {{ ucfirst($t->status) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $t->due_date ? \Carbon\Carbon::parse($t->due_date)->format('d M Y') : '-' }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $t->tanggal_kembali ? \Carbon\Carbon::parse($t->tanggal_kembali)->format('d M Y') : '-' }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">Rp {{ number_format($t->penalty_amount ?? 0, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">#{{ $t->order_id ?? '-' }}</td>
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
