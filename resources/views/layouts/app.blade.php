<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Laundry App')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="min-h-screen flex flex-col">
        <nav class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <span class="font-bold text-xl text-indigo-600">Laundry Manager</span>
                    </div>
                    <div class="flex items-center space-x-4" id="nav-links">
                        @auth
                            <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600">Dashboard</a>
                            <a href="{{ route('orders.index') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600">Orders</a>
                            <a href="{{ route('customers.ui.index') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600">Customers</a>
                            <a href="{{ route('services.ui.index') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600">Services</a>
                            @if(auth()->user()?->role === 'admin')
                                <a href="{{ url('/users') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600">Users</a>
                            @endif
                            <form method="POST" action="{{ url('/logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm font-medium text-gray-600 hover:text-indigo-600">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600">Login</a>
                            <a href="{{ url('/register') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600">Register</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>

        <footer class="bg-white border-t mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-center text-gray-500 text-sm">
                Aplikasi Management Transaksi Laundry
            </div>
        </footer>
    </div>

    @vite('resources/js/app.js')
    @stack('scripts')
</body>
</html>