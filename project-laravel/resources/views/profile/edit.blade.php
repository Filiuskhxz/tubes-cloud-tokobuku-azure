@extends('layouts.storefront')

@section('title', 'Profil Saya - IAE Store')

@section('content')
<section class="min-h-screen bg-gray-50 py-10 md:py-14">
    <div class="max-w-7xl mx-auto px-4 md:px-6">

        <!-- Back Link -->
        <div class="mb-6">
            <a href="{{ route('ecommerce.products.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-gray-900 transition">
                <span>←</span>
                <span>Kembali ke Toko</span>
            </a>
        </div>

        <!-- Header Card -->
        <div class="relative overflow-hidden bg-white rounded-[32px] p-6 md:p-8 shadow-xl border border-gray-100 mb-8">
            <div class="absolute top-0 right-0 w-80 h-80 bg-gradient-to-br from-blue-100 via-purple-100 to-pink-100 rounded-full blur-3xl opacity-70 translate-x-24 -translate-y-32"></div>

            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
                <div class="flex items-center gap-5">
                    <div class="w-20 h-20 rounded-3xl bg-gradient-hero text-white flex items-center justify-center text-3xl font-extrabold shadow-xl shadow-purple-500/20">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <div>
                        <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-purple-500">
                            Account Center
                        </p>

                        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2">
                            Halo, {{ $user->name }}
                        </h1>

                        <p class="text-gray-500 mt-2 max-w-2xl">
                            Kelola profil, keamanan akun, serta informasi poin member kamu di IAE Store.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('reward.redirect') }}" class="px-5 py-3 rounded-full bg-white border border-gray-200 text-gray-700 text-sm font-extrabold hover:bg-gray-50 hover:border-purple-200 hover:text-purple-600 transition shadow-sm">
                        Reward Exchange
                    </a>

                    <a href="{{ route('donation.redirect') }}" class="px-5 py-3 rounded-full bg-white border border-gray-200 text-gray-700 text-sm font-extrabold hover:bg-gray-50 hover:border-pink-200 hover:text-pink-600 transition shadow-sm">
                        Donasi Buku
                    </a>

                    <a href="{{ route('literaplus.redirect') }}" class="px-5 py-3 rounded-full bg-gray-900 text-white text-sm font-extrabold hover:bg-gray-800 transition shadow-lg shadow-gray-900/10">
                        LiteraPlus ↗
                    </a>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Sidebar -->
            <aside class="space-y-6">

                <!-- Point Card -->
                <div class="bg-white rounded-[32px] p-7 shadow-lg border border-gray-100">
                    <div class="flex items-start justify-between gap-4 mb-6">
                        <div>
                            <p class="text-sm font-bold text-gray-500">
                                Total Poin
                            </p>

                            <div class="flex items-end gap-2 mt-2">
                                <h2 class="text-6xl font-extrabold text-gradient">
                                    {{ $pointData['total_points'] ?? 0 }}
                                </h2>

                                <span class="text-gray-500 font-bold pb-3">
                                    poin
                                </span>
                            </div>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-50 to-purple-50 flex items-center justify-center text-2xl">
                            ⭐
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-100">
                        <p class="text-xs uppercase tracking-[0.16em] text-gray-400 font-extrabold">
                            Level Member
                        </p>

                        <p class="mt-2 text-2xl font-extrabold text-gray-900">
                            {{ $pointData['member_level'] ?? 'Bronze' }}
                        </p>

                        <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                            {{ $pointData['current_level_benefit'] ?? 'Poin normal dari setiap transaksi.' }}
                        </p>
                    </div>

                    <div class="mt-6">
                        <div class="flex justify-between text-xs text-gray-500 mb-2">
                            <span class="font-bold">Progress Level</span>
                            <span>{{ $pointData['points_to_next_level'] ?? 0 }} poin lagi</span>
                        </div>

                        <div class="w-full h-3 rounded-full bg-gray-100 overflow-hidden">
                            <div
                                class="h-full rounded-full bg-gradient-hero"
                                style="width: {{ $pointData['progress_percentage'] ?? 0 }}%;"
                            ></div>
                        </div>
                    </div>
                </div>

                <!-- Summary Card -->
                <div class="bg-white rounded-[32px] p-7 shadow-lg border border-gray-100">
                    <h3 class="text-xl font-extrabold text-gray-900 mb-5">
                        Ringkasan Poin
                    </h3>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center rounded-2xl bg-blue-50 px-4 py-3">
                            <span class="text-sm font-bold text-blue-700">Pembelian</span>
                            <span class="text-sm font-extrabold text-blue-700">
                                {{ $pointData['stats']['points_from_purchase'] ?? 0 }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center rounded-2xl bg-purple-50 px-4 py-3">
                            <span class="text-sm font-bold text-purple-700">Donasi</span>
                            <span class="text-sm font-extrabold text-purple-700">
                                {{ $pointData['stats']['points_from_donation'] ?? 0 }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center rounded-2xl bg-pink-50 px-4 py-3">
                            <span class="text-sm font-bold text-pink-700">Ditukar</span>
                            <span class="text-sm font-extrabold text-pink-700">
                                {{ $pointData['stats']['redeemed_points'] ?? 0 }}
                            </span>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Main Forms -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-[32px] p-7 md:p-9 shadow-lg border border-gray-100">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="bg-white rounded-[32px] p-7 md:p-9 shadow-lg border border-gray-100">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="bg-white rounded-[32px] p-7 md:p-9 shadow-lg border border-red-100">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</section>
@endsection