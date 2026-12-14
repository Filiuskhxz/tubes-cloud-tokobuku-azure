<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Toko Buku Pintar') }} - Control Panel</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        .admin-shell {
            background:
                radial-gradient(circle at top left, rgba(99, 102, 241, 0.08), transparent 30%),
                radial-gradient(circle at top right, rgba(16, 185, 129, 0.08), transparent 28%),
                #f6f7f9;
        }
    </style>
</head>

<body class="font-sans antialiased text-slate-950 bg-[#f6f7f9] selection:bg-slate-900 selection:text-white">
    <div class="min-h-screen admin-shell flex flex-col">
        @include('layouts.navigation')

        @isset($header)
            <header class="border-b border-slate-200 bg-white/80 backdrop-blur-xl">
                <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="flex-grow w-full py-8">
            @isset($header)
                {{-- Halaman yang pakai slot header (edit, create dengan header slot) --}}
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            @else
                {{-- Halaman yang sudah punya container sendiri di dalam view --}}
                {{ $slot }}
            @endisset
        </main>

        <footer class="py-8 text-center text-sm text-slate-400 font-semibold border-t border-slate-200 bg-white/70">
            &copy; {{ date('Y') }} Toko Buku Pintar. Admin Control Panel.
        </footer>
    </div>
</body>
</html>