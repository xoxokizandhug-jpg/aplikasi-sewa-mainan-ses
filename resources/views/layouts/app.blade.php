@php
    $permissions = \App\Models\MenuPermission::where('role', Auth::user()->role)->pluck('can_access', 'menu_name')->toArray();
    
    // Helper function to check permission
    $canAccess = function($menu) use ($permissions) {
        return isset($permissions[$menu]) && $permissions[$menu];
    };
@endphp

<!DOCTYPE html>
<html lang="en" class="h-full bg-black">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'UKK - Sewa Mainan')</title>

  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full font-sans antialiased text-gray-300 bg-black selection:bg-indigo-500 selection:text-white">

<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="hidden w-64 overflow-y-auto bg-gray-900 border-r border-gray-800 md:block flex-shrink-0">
        <div class="flex items-center justify-center h-16 bg-gray-900 border-b border-gray-800">
             <h1 class="text-xl font-bold tracking-wider text-white uppercase">Sewa Toys</h1>
        </div>
        
        <nav class="mt-5 px-4 space-y-1">
            @if(Auth::check())
            
                @if($canAccess('dashboard'))
                <a href="{{ route(Auth::user()->role . '.dashboard') }}" class="{{ Request::routeIs('*.dashboard') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-tachometer-alt me-3 w-6 text-center {{ Request::routeIs('*.dashboard') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    Dashboard
                </a>
                @endif

                @if($canAccess('notifications'))
                <a href="{{ route(Auth::user()->role . '.notifications') }}" class="{{ Request::routeIs('*.notifications') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-bell me-3 w-6 text-center {{ Request::routeIs('*.notifications') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    Notifikasi
                </a>
                @endif

                @if(Auth::user()->role === 'super_admin')
                <a href="{{ route('super_admin.access_control.index') }}" class="{{ Request::routeIs('super_admin.access_control.index') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-user-shield me-3 w-6 text-center {{ Request::routeIs('super_admin.access_control.index') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    Hak Akses
                </a>
                @endif

                @if($canAccess('users'))
                <a href="{{ route(Auth::user()->role == 'super_admin' ? 'super_admin.users' : 'users') }}" class="{{ Request::routeIs('*.users*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-users me-3 w-6 text-center {{ Request::routeIs('*.users*') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    Kelola User
                </a>
                @endif

                @if($canAccess('categories'))
                <a href="{{ route(Auth::user()->role . '.categories') }}" class="{{ Request::routeIs('*.categories*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-tags me-3 w-6 text-center {{ Request::routeIs('*.categories*') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    Kelola Kategori
                </a>
                @endif

                @if($canAccess('toys'))
                <a href="{{ route(Auth::user()->role == 'user' ? 'user.catalog' : Auth::user()->role . '.toys') }}" class="{{ Request::routeIs('*.toys*') || Request::routeIs('*.catalog') || Request::routeIs('*.rent') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-gamepad me-3 w-6 text-center {{ Request::routeIs('*.toys*') || Request::routeIs('*.catalog') || Request::routeIs('*.rent') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    {{ Auth::user()->role == 'user' ? 'Katalog Mainan' : 'Kelola Mainan' }}
                </a>
                @endif

                @if($canAccess('packages'))
                <a href="{{ route(Auth::user()->role == 'user' ? 'user.packages.catalog' : Auth::user()->role . '.packages') }}" class="{{ Request::routeIs('*.packages*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-box me-3 w-6 text-center {{ Request::routeIs('*.packages*') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    {{ Auth::user()->role == 'user' ? 'Paket Sewa' : 'Kelola Paket' }}
                </a>
                @endif

                @if(Auth::user()->role == 'user' && $canAccess('orders'))
                <a href="{{ route('user.cart') }}" class="{{ Request::routeIs('user.cart') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-shopping-cart me-3 w-6 text-center {{ Request::routeIs('user.cart') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    Keranjang
                </a>
                <a href="{{ route('user.history') }}" class="{{ Request::routeIs('user.history') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-history me-3 w-6 text-center {{ Request::routeIs('user.history') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    Riwayat Sewa
                </a>
                @endif

                @if($canAccess('payments'))
                <a href="{{ route(Auth::user()->role . '.payments') }}" class="{{ Request::routeIs('*.payments*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-money-bill-wave me-3 w-6 text-center {{ Request::routeIs('*.payments*') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    Pembayaran
                </a>
                @endif

                @if($canAccess('orders'))
                <a href="{{ route(Auth::user()->role . '.orders') }}" class="{{ Request::routeIs('*.orders*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-clipboard-list me-3 w-6 text-center {{ Request::routeIs('*.orders*') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    Orders
                </a>
                @endif

                @if($canAccess('shipping'))
                <a href="{{ route(Auth::user()->role == 'admin' ? 'admin.shippings' : 'super_admin.shippings') }}" class="{{ Request::routeIs('*.shippings*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-truck me-3 w-6 text-center {{ Request::routeIs('*.shippings*') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    Pengiriman
                </a>
                @endif

                @if($canAccess('transactions'))
                <a href="{{ route(Auth::user()->role == 'user' ? 'user.history' : Auth::user()->role . '.transactions') }}" class="{{ Request::routeIs('*.transactions*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-exchange-alt me-3 w-6 text-center {{ Request::routeIs('*.transactions*') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    Transaksi
                </a>
                @endif

                @if($canAccess('reports'))
                <a href="{{ route(Auth::user()->role == 'admin' ? 'admin.reports.finance' : 'super_admin.reports.finance') }}" class="{{ Request::routeIs('*.reports*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-chart-line me-3 w-6 text-center {{ Request::routeIs('*.reports*') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    Laporan
                </a>
                @endif

                @if($canAccess('logs'))
                <a href="{{ route(Auth::user()->role . '.logs') }}" class="{{ Request::routeIs('*.logs*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                    <i class="fas fa-list me-3 w-6 text-center {{ Request::routeIs('*.logs*') ? 'text-indigo-400' : 'text-gray-500 group-hover:text-gray-300' }}"></i> 
                    Log Aktivitas
                </a>
                @endif

                <div class="mt-8 pt-4 border-t border-gray-800">
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-gray-400 hover:bg-red-900/20 hover:text-red-400 group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                        <i class="fas fa-sign-out-alt me-3 w-6 text-center text-gray-500 group-hover:text-red-400"></i>
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>
            @endif
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex flex-col flex-1 min-w-0 overflow-hidden">
        <!-- Top Header -->
        <header class="flex items-center justify-between h-16 px-6 py-4 bg-gray-900 border-b border-gray-800">
            <div class="flex items-center">
                 <!-- Mobile menu button -->
                <button type="button" class="text-gray-400 hover:text-white focus:outline-none focus:text-white md:hidden">
                    <i class="fas fa-bars fa-lg"></i>
                </button>
            </div>
            
            <div class="flex items-center">
                @if(Auth::check())
                <span class="text-gray-300 text-sm me-4">Hello, <span class="font-semibold text-white">{{ Auth::user()->name }}</span> ({{ ucfirst(Auth::user()->role) }})</span>
                @else
                <a href="{{ route('login') }}" class="text-gray-300 hover:text-white text-sm font-medium transition-colors">Login</a>
                @endif
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-black p-6">
            <div class="max-w-7xl mx-auto">
                <!-- Page Header -->
                <div class="mb-8 border-b border-gray-800 pb-4">
                     <h2 class="text-2xl font-bold leading-7 text-white sm:text-3xl sm:truncate">
                        @yield('title')
                    </h2>
                </div>

                <!-- Flash Messages -->
                @if(session('success'))
                <div class="mb-6 rounded-md bg-green-900/30 p-4 border border-green-800">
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
                <div class="mb-6 rounded-md bg-red-900/30 p-4 border border-red-800">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-times-circle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-red-300">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Content -->
                <div class="bg-gray-900 rounded-lg shadow-sm border border-gray-800 p-6">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
