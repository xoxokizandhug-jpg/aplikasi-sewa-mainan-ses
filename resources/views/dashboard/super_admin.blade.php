@extends('layouts.app')

@section('title', 'Super Admin Dashboard')

@section('content')
<div class="space-y-6">
    <div class="border-b border-gray-800 pb-5">
        <h3 class="text-base font-semibold leading-6 text-white">Super Admin Overview</h3>
    </div>
    <div class="bg-gray-800 shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-white">Selamat Datang, {{ Auth::user()->name }}!</h3>
            <div class="mt-2 max-w-xl text-sm text-gray-400">
                <p>Ini adalah halaman dashboard dengan akses penuh (Super Admin).</p>
            </div>
            <div class="mt-5">
                <div class="rounded-md bg-indigo-900/50 p-4 border border-indigo-700">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-indigo-400"></i>
                        </div>
                        <div class="ml-3 flex-1 md:flex md:justify-between">
                            <p class="text-sm text-indigo-200">Role Anda: <span class="font-bold text-white">{{ Auth::user()->role }}</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
