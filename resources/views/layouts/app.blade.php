<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SCPS - School Contribution Payment System</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom CSS (Red, Yellow/Gold, Green, White Theme) -->
    <link rel="stylesheet" href="{{ asset('css/scps-custom.css') }}">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    @include('layouts.navigation')

    <!-- Page Header -->
    <!-- ✅ Changed from gradient-navy to gradient-red -->
    <div class="gradient-red py-8 px-4 sm:px-6 lg:px-8 shadow-lg">
        <div class="max-w-7xl mx-auto">
            @yield('header')
        </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 fade-in">
        @yield('content')
    </main>

    <!-- Footer -->
    <!-- ✅ Changed from gradient-navy to gradient-red -->
    <footer class="gradient-red text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-sm">&copy; {{ date('Y') }} School Contribution Payment System. All rights reserved.</p>
            <p class="text-xs text-amber-200 mt-2">Secured with Blockchain Technology</p>
        </div>
    </footer>

    <!-- Custom JavaScript -->
    @stack('scripts')
</body>

</html>