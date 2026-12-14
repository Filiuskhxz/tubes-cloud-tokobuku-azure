@php
    $user = Auth::user();

    $isAdmin = $user && method_exists($user, 'isAdmin')
        ? $user->isAdmin()
        : (($user->role ?? null) === 'admin');

    $navClass = function ($active) {
        return $active
            ? 'bg-slate-950 text-white shadow-sm'
            : 'text-slate-500 hover:text-slate-950 hover:bg-slate-100';
    };
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-white/90 backdrop-blur-xl border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="h-20 flex items-center justify-between gap-6">

            {{-- Brand --}}
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 shrink-0">
                <div class="w-10 h-10 rounded-2xl bg-slate-950 text-white flex items-center justify-center text-sm font-bold shadow-sm">
                    B.
                </div>

                <div class="leading-tight">
                    <p class="text-[10px] uppercase tracking-[0.22em] text-slate-400 font-semibold">
                        Toko Buku Pintar
                    </p>

                    <h1 class="text-base font-bold text-slate-950">
                        {{ $isAdmin ? 'Admin Panel' : 'Member Area' }}
                    </h1>
                </div>
            </a>

            {{-- Desktop Menu --}}
            <div class="hidden lg:flex items-center justify-center flex-1 min-w-0">
                <div class="flex items-center gap-1 bg-slate-50 border border-slate-200 rounded-full p-1.5 overflow-x-auto">

                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $navClass(request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('customer.dashboard')) }}">
                        Dashboard
                    </a>

                    @if($isAdmin)
                        <a href="{{ route('admin.ecommerce-products.index') }}"
                           class="px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $navClass(request()->routeIs('admin.ecommerce-products.*')) }}">
                            Produk
                        </a>

                        <a href="{{ route('admin.categories.index') }}"
                           class="px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $navClass(request()->routeIs('admin.categories.*')) }}">
                            Kategori
                        </a>

                        <a href="{{ route('admin.customers.index') }}"
                           class="px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $navClass(request()->routeIs('admin.customers.*')) }}">
                            Pelanggan
                        </a>

                        <a href="{{ route('admin.donations.index') }}"
                           class="px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $navClass(request()->routeIs('admin.donations.*')) }}">
                            Donasi
                        </a>

                        <a href="{{ route('admin.literaplus.barter') }}"
                           class="px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $navClass(request()->routeIs('admin.literaplus.barter')) }}">
                            Barter
                        </a>

                        <a href="{{ route('admin.reward-books.index') }}"
                           class="px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $navClass(request()->routeIs('admin.reward-books.*')) }}">
                            Reward
                        </a>
                    @else
                        <a href="{{ route('cart.index') }}"
                           class="px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $navClass(request()->routeIs('cart.index')) }}">
                            Cart
                        </a>

                        <a href="{{ route('shipping.tracking') }}"
                           class="px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $navClass(request()->routeIs('shipping.tracking')) }}">
                            Tracking
                        </a>

                        <a href="{{ route('points.redirect') }}"
                           class="px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $navClass(request()->routeIs('points.redirect')) }}">
                            Poin
                        </a>

                        <a href="{{ route('donation.redirect') }}"
                           class="px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $navClass(request()->routeIs('donation.redirect')) }}">
                            Donasi
                        </a>

                        <a href="{{ route('reward.redirect') }}"
                           class="px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $navClass(request()->routeIs('reward.redirect')) }}">
                            Reward
                        </a>
                    @endif
                </div>
            </div>

            {{-- User Dropdown --}}
            <div class="hidden sm:flex items-center gap-3 shrink-0">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-white border border-slate-200 hover:bg-slate-50 transition shadow-sm">
                            <span class="w-8 h-8 rounded-full bg-slate-950 text-white flex items-center justify-center text-xs font-semibold">
                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                            </span>

                            <span class="hidden xl:block text-left leading-tight max-w-[130px]">
                                <span class="block text-sm font-semibold text-slate-950 truncate">
                                    {{ $user->name ?? 'User' }}
                                </span>

                                <span class="block text-[11px] font-medium text-slate-400 truncate">
                                    {{ $isAdmin ? 'Administrator' : 'Customer' }}
                                </span>
                            </span>

                            <svg class="w-4 h-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-slate-100">
                            <p class="text-sm font-semibold text-slate-950 truncate">
                                {{ $user->name ?? 'User' }}
                            </p>

                            <p class="text-xs text-slate-400 font-medium truncate">
                                {{ $user->email ?? '-' }}
                            </p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        @if($isAdmin)
                            <x-dropdown-link :href="route('admin.dashboard')">
                                Admin Dashboard
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('admin.ecommerce-products.index')">
                                Kelola Produk
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('admin.donations.index')">
                                Kelola Donasi
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('admin.literaplus.barter')">
                                Kelola Barter
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('admin.reward-books.index')">
                                Kelola Reward
                            </x-dropdown-link>
                        @else
                            <x-dropdown-link :href="route('points.redirect')">
                                Poin Saya
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('donation.redirect')">
                                Donasi Buku
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('reward.redirect')">
                                Reward Exchange
                            </x-dropdown-link>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                                class="text-red-600"
                            >
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Mobile Button --}}
            <button
                @click="open = ! open"
                class="lg:hidden inline-flex items-center justify-center p-2 rounded-2xl text-slate-500 hover:text-slate-950 hover:bg-slate-100 transition"
            >
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path
                        :class="{'hidden': open, 'inline-flex': ! open }"
                        class="inline-flex"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"
                    />

                    <path
                        :class="{'hidden': ! open, 'inline-flex': open }"
                        class="hidden"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"
                    />
                </svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div
            :class="{'block': open, 'hidden': ! open}"
            class="hidden lg:hidden pb-4"
        >
            <div class="bg-white border border-slate-200 rounded-[28px] p-3 shadow-sm space-y-1">

                <x-responsive-nav-link
                    :href="route('dashboard')"
                    :active="request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('customer.dashboard')"
                >
                    Dashboard
                </x-responsive-nav-link>

                @if($isAdmin)
                    <x-responsive-nav-link
                        :href="route('admin.ecommerce-products.index')"
                        :active="request()->routeIs('admin.ecommerce-products.*')"
                    >
                        Produk
                    </x-responsive-nav-link>

                    <x-responsive-nav-link
                        :href="route('admin.categories.index')"
                        :active="request()->routeIs('admin.categories.*')"
                    >
                        Kategori
                    </x-responsive-nav-link>

                    <x-responsive-nav-link
                        :href="route('admin.customers.index')"
                        :active="request()->routeIs('admin.customers.*')"
                    >
                        Pelanggan
                    </x-responsive-nav-link>

                    <x-responsive-nav-link
                        :href="route('admin.donations.index')"
                        :active="request()->routeIs('admin.donations.*')"
                    >
                        Donasi
                    </x-responsive-nav-link>

                    <x-responsive-nav-link
                        :href="route('admin.literaplus.barter')"
                        :active="request()->routeIs('admin.literaplus.barter')"
                    >
                        Barter
                    </x-responsive-nav-link>

                    <x-responsive-nav-link
                        :href="route('admin.reward-books.index')"
                        :active="request()->routeIs('admin.reward-books.*')"
                    >
                        Reward
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link
                        :href="route('cart.index')"
                        :active="request()->routeIs('cart.index')"
                    >
                        Cart
                    </x-responsive-nav-link>

                    <x-responsive-nav-link
                        :href="route('shipping.tracking')"
                        :active="request()->routeIs('shipping.tracking')"
                    >
                        Tracking Pengiriman
                    </x-responsive-nav-link>

                    <x-responsive-nav-link
                        :href="route('points.redirect')"
                        :active="request()->routeIs('points.redirect')"
                    >
                        Poin Saya
                    </x-responsive-nav-link>

                    <x-responsive-nav-link
                        :href="route('donation.redirect')"
                        :active="request()->routeIs('donation.redirect')"
                    >
                        Donasi Buku
                    </x-responsive-nav-link>

                    <x-responsive-nav-link
                        :href="route('reward.redirect')"
                        :active="request()->routeIs('reward.redirect')"
                    >
                        Reward
                    </x-responsive-nav-link>
                @endif

                <div class="border-t border-slate-100 pt-3 mt-3">
                    <div class="px-4 pb-3">
                        <p class="font-semibold text-base text-slate-950">
                            {{ $user->name ?? 'User' }}
                        </p>

                        <p class="font-medium text-sm text-slate-400">
                            {{ $user->email ?? '-' }}
                        </p>
                    </div>

                    <x-responsive-nav-link :href="route('profile.edit')">
                        Profile
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link
                            :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                        >
                            Log Out
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>