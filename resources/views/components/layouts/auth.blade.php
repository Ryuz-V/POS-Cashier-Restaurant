<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Sign In' }} - Amarta Boga POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F4F5F8] text-gray-900 antialiased min-h-screen flex items-center justify-center p-3 sm:p-6 lg:p-8">
    <!-- Main Card Container -->
    <div class="w-full max-w-md bg-white rounded-lg shadow-[0_20px_50px_rgba(0,0,0,0.07)] border border-gray-100 overflow-hidden">
        <!-- Clean White Login Form Slot -->
        <div class="p-8 sm:p-10 flex flex-col justify-center bg-white">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
