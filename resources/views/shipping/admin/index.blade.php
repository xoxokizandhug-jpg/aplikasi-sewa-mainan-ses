@extends('layouts.app')

@section('title', 'Pengiriman')
@section('header_title', 'Pengiriman')
@section('header_subtitle', 'Kelola status pengiriman')

@section('content')
<div class="space-y-6">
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

    <div class="bg-gray-800 shadow-sm ring-1 ring-gray-700 sm:rounded-xl">
        <div class="px-4 py-5 sm:p-6">
            <div class="flow-root">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                        <table class="min-w-full divide-y divide-gray-700">
                            <thead>
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-0">#</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Order</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">User</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Alamat</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Jadwal</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Status</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Resi</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                        <span class="sr-only">Aksi</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @foreach($shippings as $s)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-300 sm:pl-0">{{ $s->id }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">#{{ $s->order_id }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $s->user->name ?? $s->user->email ?? 'User Terhapus' }}</td>
                                    <td class="px-3 py-4 text-sm text-gray-300 max-w-[260px] truncate">{{ $s->address }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $s->schedule_at ? \Carbon\Carbon::parse($s->schedule_at)->format('d M Y') : '-' }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <span class="inline-flex items-center rounded-md bg-blue-400/10 px-2 py-1 text-xs font-medium text-blue-400 ring-1 ring-inset ring-blue-400/20">{{ $s->status }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $s->tracking_number ?? '-' }}</td>
                                    <td class="whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                        <form action="{{ route('admin.shippings.status', $s->id) }}" method="POST" class="flex items-center gap-2 justify-end">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="block w-24 rounded-md border-0 bg-gray-700 py-1.5 text-white shadow-sm ring-1 ring-inset ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-xs sm:leading-6" required>
                                                <option value="Diproses" {{ $s->status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                                <option value="Dikirim" {{ $s->status === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                                                <option value="Diterima" {{ $s->status === 'Diterima' ? 'selected' : '' }}>Diterima</option>
                                            </select>
                                            <input type="text" name="tracking_number" class="block w-24 rounded-md border-0 bg-gray-700 py-1.5 text-white shadow-sm ring-1 ring-inset ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-xs sm:leading-6" placeholder="No. Resi" value="{{ $s->tracking_number }}">
                                            <button class="rounded-md bg-indigo-600 px-2.5 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Update</button>
                                        </form>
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
