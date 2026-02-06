@extends('layouts.app')

@section('title', 'Hak Akses Menu')

@section('content')
<div class="space-y-6">
    <div class="border-b border-gray-800 pb-5">
        <h3 class="text-base font-semibold leading-6 text-white">Hak Akses Menu</h3>
        <p class="mt-2 text-sm text-gray-400">Manajemen Hak Akses Menu Aplikasi untuk setiap Role.</p>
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
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('super_admin.access_control.update') }}" method="POST">
                @csrf
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-900">
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6">Role</th>
                                @foreach($menus as $menu)
                                    <th scope="col" class="px-3 py-3.5 text-center text-sm font-semibold text-white">{{ ucfirst($menu) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700 bg-gray-800">
                            @foreach($roles as $role)
                            <tr class="hover:bg-gray-700/50 transition-colors">
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-white sm:pl-6">
                                    {{ ucfirst(str_replace('_', ' ', $role)) }}
                                </td>
                                @foreach($menus as $menu)
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300 text-center">
                                    <div class="flex items-center justify-center">
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="permissions[{{ $role }}][{{ $menu }}]" value="1" class="sr-only peer" {{ $matrix[$role][$menu] ? 'checked' : '' }}>
                                            <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-indigo-500 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                        </label>
                                    </div>
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-6 flex items-center justify-end gap-x-6">
                    <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Simpan Hak Akses</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
