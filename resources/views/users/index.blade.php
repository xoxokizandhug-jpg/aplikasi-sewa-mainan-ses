@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
<div class="space-y-6">
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h3 class="text-base font-semibold leading-6 text-white">Daftar User</h3>
            <p class="mt-2 text-sm text-gray-400">Manajemen akun pengguna dan hak akses.</p>
        </div>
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
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Nama</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Email</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Role</th>
                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                            <span class="sr-only">Aksi</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700 bg-gray-800">
                    @forelse($users as $i => $u)
                    <tr class="hover:bg-gray-700/50 transition-colors">
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-white sm:pl-6">{{ $i + 1 }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $u->name }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $u->email }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">
                            <span class="inline-flex items-center rounded-md bg-blue-400/10 px-2 py-1 text-xs font-medium text-blue-400 ring-1 ring-inset ring-blue-400/20">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('super_admin.users.edit', $u->id) }}" class="text-indigo-400 hover:text-indigo-300 bg-indigo-900/20 px-3 py-1.5 rounded-md transition-colors">Edit</a>
                                <form action="{{ route('super_admin.users.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 bg-red-900/20 px-3 py-1.5 rounded-md transition-colors" {{ $u->id == Auth::id() ? 'disabled' : '' }}>Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-3 py-8 text-center text-sm text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-users text-gray-600 text-3xl mb-2"></i>
                                <p>Belum ada user.</p>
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
