<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'IAE Store') }} - Akun</title>

        <!-- Modern Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .font-grotesk { font-family: 'Space Grotesk', sans-serif; }
            
            /* Background blob animation */
            .animate-blob { animation: blob 8s infinite; }
            .animation-delay-2000 { animation-delay: 2s; }
            .animation-delay-4000 { animation-delay: 4s; }
            @keyframes blob {
                0% { transform: translate(0px, 0px) scale(1); }
                33% { transform: translate(30px, -50px) scale(1.1); }
                66% { transform: translate(-20px, 20px) scale(0.9); }
                100% { transform: translate(0px, 0px) scale(1); }
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased selection:bg-purple-600 selection:text-white relative overflow-hidden bg-[#f8fafc] min-h-screen">
        
        <!-- Premium Floating Gradient Animations -->
        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 -left-10 w-[500px] h-[500px] bg-blue-400 rounded-full mix-blend-multiply filter blur-[100px] opacity-30 animate-blob"></div>
            <div class="absolute top-10 right-0 w-[500px] h-[500px] bg-purple-400 rounded-full mix-blend-multiply filter blur-[100px] opacity-30 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-32 left-1/2 -translate-x-1/2 w-[600px] h-[400px] bg-pink-400 rounded-full mix-blend-multiply filter blur-[100px] opacity-20 animate-blob animation-delay-4000"></div>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-10 sm:pt-0 relative z-10 px-6">
            
            <!-- Logo area -->
            <div class="mb-8 transform hover:scale-105 transition duration-500 hover:rotate-2">
                <a href="{{ route('landing') }}" class="flex items-center space-x-3 bg-white/70 backdrop-blur-xl px-8 py-4 rounded-[2rem] shadow-xl shadow-purple-500/10 border border-white">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 via-purple-500 to-pink-500 flex items-center justify-center text-white font-grotesk font-bold text-2xl shadow-lg">
                        B.
                    </div>
                    <span class="text-3xl font-extrabold tracking-tighter text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600 drop-shadow-sm font-grotesk">IAE STORE</span>
                </a>
            </div>

            <!-- Main Auth Card -->
            <div class="w-full sm:max-w-md px-8 py-10 bg-white/80 backdrop-blur-2xl shadow-[0_20px_50px_-12px_rgba(0,0,0,0.1)] border border-white rounded-[2.5rem] relative overflow-hidden group">
                <!-- Glossy shine on card -->
                <div class="absolute inset-0 bg-gradient-to-tr from-white/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                
                {{ $slot }}
            </div>
            
            <p class="mt-8 text-sm text-gray-500/80 font-bold tracking-widest uppercase">
                &copy; {{ date('Y') }} IAE Store. Modern Booking.
            </p>
        </div>
    </body>
</html>
