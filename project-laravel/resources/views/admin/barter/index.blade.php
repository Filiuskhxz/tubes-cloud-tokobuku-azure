<x-app-layout>
    @php
        $transactions = $transactions ?? [];
        $stats = $stats ?? [];

        $total = $stats['total'] ?? count($transactions);
        $waitingPayment = $stats['waiting_payment'] ?? 0;
        $paid = $stats['paid'] ?? 0;
        $waiting = $stats['waiting'] ?? 0;
        $received = $stats['received'] ?? 0;
        $shipping = $stats['shipping'] ?? 0;
        $completed = $stats['completed'] ?? 0;
        $revenue = $stats['revenue'] ?? 0;

        function barter_status_label($status) {
            return match ($status) {
                'waiting_payment' => 'Menunggu Pembayaran Fee',
                'waiting_users_ship' => 'Menunggu User Mengirim Buku',
                'received_one_book' => 'Satu Buku Diterima',
                'received_both_books' => 'Dua Buku Diterima',
                'shipping_to_users' => 'Sedang Dikirim ke User',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
                default => 'Menunggu Proses',
            };
        }

        function barter_status_class($status) {
            return match ($status) {
                'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                'cancelled' => 'bg-red-50 text-red-700 border-red-100',
                'shipping_to_users' => 'bg-indigo-50 text-indigo-700 border-indigo-100',
                'received_one_book', 'received_both_books' => 'bg-blue-50 text-blue-700 border-blue-100',
                'waiting_payment' => 'bg-orange-50 text-orange-700 border-orange-100',
                default => 'bg-amber-50 text-amber-700 border-amber-100',
            };
        }

        function barter_payment_label($status) {
            return match ($status) {
                'paid' => 'Fee Dibayar',
                'unpaid' => 'Fee Belum Dibayar',
                'expired' => 'Pembayaran Kedaluwarsa',
                'failed' => 'Pembayaran Gagal',
                default => 'Fee Belum Dibayar',
            };
        }

        function barter_payment_class($status) {
            return match ($status) {
                'paid' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                'expired', 'failed' => 'bg-red-50 text-red-700 border-red-100',
                default => 'bg-orange-50 text-orange-700 border-orange-100',
            };
        }

        function barter_condition_label($condition) {
            return match ($condition) {
                'new' => 'Baru',
                'like_new' => 'Seperti Baru',
                'good' => 'Baik',
                'fair' => 'Cukup',
                'poor' => 'Kurang Baik',
                default => $condition ?: 'Tidak diketahui',
            };
        }
    @endphp

    <div class="min-h-screen bg-[#F7F5F2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <section class="mb-6">
                <div class="bg-white border border-slate-200 rounded-[28px] shadow-sm px-6 py-6 md:px-7">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold">
                                Admin LiteraPlus
                            </p>

                            <h1 class="text-3xl md:text-4xl font-semibold tracking-tight text-slate-950 mt-2">
                                Transaksi Barter
                            </h1>

                            <p class="text-slate-500 mt-2 max-w-2xl leading-relaxed">
                                Kelola transaksi barter buku dari LiteraSwap. Data tetap berasal dari microservice LiteraPlus, tetapi tampilannya menyatu di admin panel toko buku.
                            </p>
                        </div>

                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-950 text-white text-sm font-semibold hover:bg-black transition shadow-sm"
                        >
                            Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </section>

            @if(session('success'))
                <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-4 text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            @if($error)
                <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-4 text-sm font-semibold">
                    {{ $error }}
                </div>
            @endif

            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-6 gap-4 mb-6">
                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                        Total
                    </p>

                    <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                        {{ number_format($total) }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-3">
                        Semua transaksi barter.
                    </p>
                </div>
                <div class="bg-white border border-orange-100 rounded-[24px] p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.16em] text-orange-600 font-semibold">
                        Belum Bayar
                    </p>

                    <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                        {{ number_format($waitingPayment) }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-3">
                        Menunggu fee barter.
                    </p>
                </div>
                <div class="bg-white border border-amber-100 rounded-[24px] p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.16em] text-amber-600 font-semibold">
                        Menunggu
                    </p>

                    <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                        {{ number_format($waiting) }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-3">
                        User mengirim buku.
                    </p>
                </div>

                <div class="bg-white border border-blue-100 rounded-[24px] p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.16em] text-blue-600 font-semibold">
                        Diterima
                    </p>

                    <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                        {{ number_format($received) }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-3">
                        Buku diterima admin.
                    </p>
                </div>

                <div class="bg-white border border-indigo-100 rounded-[24px] p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.16em] text-indigo-600 font-semibold">
                        Dikirim
                    </p>

                    <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                        {{ number_format($shipping) }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-3">
                        Buku dikirim ke user.
                    </p>
                </div>
                <div class="bg-white border border-emerald-100 rounded-[24px] p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.16em] text-emerald-600 font-semibold">
                        Revenue Fee
                    </p>

                    <h2 class="text-2xl font-semibold text-slate-950 mt-3">
                        Rp{{ number_format($revenue, 0, ',', '.') }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-3">
                        Dari biaya layanan.
                    </p>
                </div>
                <div class="bg-slate-950 rounded-[24px] p-5 shadow-sm text-white">
                    <p class="text-xs uppercase tracking-[0.16em] text-white/40 font-semibold">
                        Selesai
                    </p>

                    <h2 class="text-3xl font-semibold mt-3">
                        {{ number_format($completed) }}
                    </h2>

                    <p class="text-sm text-white/50 mt-3">
                        Transaksi selesai.
                    </p>
                </div>
            </section>

            @if(count($transactions) === 0)
                <section class="bg-white border border-slate-200 rounded-[28px] shadow-sm p-10 text-center">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center mb-5">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h11M18 7l-3-3M18 7l-3 3M17 17H6M6 17l3-3M6 17l3 3" />
                        </svg>
                    </div>

                    <h2 class="text-2xl font-semibold text-slate-950">
                        Belum ada transaksi barter
                    </h2>

                    <p class="text-slate-500 mt-2">
                        Transaksi barter akan muncul setelah ada tawaran barter yang diterima oleh pengguna.
                    </p>
                </section>
            @else
                <section class="space-y-6">
                    @foreach($transactions as $transaction)
                        @php
                            $status = $transaction['admin_status'] ?? 'waiting_payment';
                            $paymentStatus = $transaction['payment_status'] ?? 'unpaid';
                            $serviceFee = $transaction['service_fee'] ?? 5000;
                            $isPaid = $paymentStatus === 'paid';

                            $bookA = $transaction['book_a'] ?? [];
                            $bookB = $transaction['book_b'] ?? [];

                            $bookAImage = $bookA['image_url'] ?? null;
                            $bookBImage = $bookB['image_url'] ?? null;

                            $bookAReceived = $transaction['book_a_received_by_admin'] ?? false;
                            $bookBReceived = $transaction['book_b_received_by_admin'] ?? false;

                            $canShip = $isPaid && $bookAReceived && $bookBReceived && !in_array($status, ['shipping_to_users', 'completed', 'cancelled']);
                            $canComplete = $isPaid && $status === 'shipping_to_users';
                            $canCancel = !in_array($status, ['completed', 'cancelled']);
                        @endphp

                        <div class="bg-white border border-slate-200 rounded-[28px] shadow-sm overflow-hidden">
                            <div class="px-6 py-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold">
                                        Transaksi #{{ $transaction['id'] ?? '-' }}
                                    </p>

                                    <h2 class="text-2xl font-semibold text-slate-950 mt-2">
                                        {{ barter_status_label($status) }}
                                    </h2>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    <span class="inline-flex items-center justify-center px-4 py-2 rounded-full border text-sm font-semibold {{ barter_payment_class($paymentStatus) }}">
                                        {{ barter_payment_label($paymentStatus) }}
                                    </span>

                                    <span class="inline-flex items-center justify-center px-4 py-2 rounded-full border text-sm font-semibold {{ barter_status_class($status) }}">
                                        {{ barter_status_label($status) }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-6 grid grid-cols-1 xl:grid-cols-3 gap-5">
                                <div class="xl:col-span-2 grid grid-cols-1 lg:grid-cols-2 gap-5">
                                    <div class="rounded-[24px] bg-slate-50 border border-slate-100 p-5">
                                        <div class="flex items-center justify-between gap-3 mb-4">
                                            <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold">
                                                Buku A
                                            </p>

                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $bookAReceived ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-slate-100 text-slate-600' }}">
                                                {{ $bookAReceived ? 'Diterima' : 'Belum Diterima' }}
                                            </span>
                                        </div>

                                        <div class="flex gap-4">
                                            <div class="w-24 h-32 rounded-2xl bg-white border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                                                @if($bookAImage)
                                                    <img src="{{ $bookAImage }}" class="w-full h-full object-cover" alt="{{ $bookA['title'] ?? 'Buku A' }}">
                                                @else
                                                    <span class="text-xs text-slate-400">No Image</span>
                                                @endif
                                            </div>

                                            <div>
                                                <h3 class="text-lg font-semibold text-slate-950">
                                                    {{ $bookA['title'] ?? 'Buku tidak ditemukan' }}
                                                </h3>

                                                <p class="text-sm text-slate-500 mt-1">
                                                    {{ $bookA['author'] ?? 'Penulis tidak diketahui' }}
                                                </p>

                                                <div class="flex flex-wrap gap-2 mt-3">
                                                    <span class="px-3 py-1 rounded-full bg-white border border-slate-200 text-slate-700 text-xs font-semibold">
                                                        {{ $bookA['category'] ?? 'Tanpa kategori' }}
                                                    </span>

                                                    <span class="px-3 py-1 rounded-full bg-white border border-slate-200 text-slate-700 text-xs font-semibold">
                                                        {{ barter_condition_label($bookA['condition'] ?? null) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="rounded-[24px] bg-slate-50 border border-slate-100 p-5">
                                        <div class="flex items-center justify-between gap-3 mb-4">
                                            <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold">
                                                Buku B
                                            </p>

                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $bookBReceived ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-slate-100 text-slate-600' }}">
                                                {{ $bookBReceived ? 'Diterima' : 'Belum Diterima' }}
                                            </span>
                                        </div>

                                        <div class="flex gap-4">
                                            <div class="w-24 h-32 rounded-2xl bg-white border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                                                @if($bookBImage)
                                                    <img src="{{ $bookBImage }}" class="w-full h-full object-cover" alt="{{ $bookB['title'] ?? 'Buku B' }}">
                                                @else
                                                    <span class="text-xs text-slate-400">No Image</span>
                                                @endif
                                            </div>

                                            <div>
                                                <h3 class="text-lg font-semibold text-slate-950">
                                                    {{ $bookB['title'] ?? 'Buku tidak ditemukan' }}
                                                </h3>

                                                <p class="text-sm text-slate-500 mt-1">
                                                    {{ $bookB['author'] ?? 'Penulis tidak diketahui' }}
                                                </p>

                                                <div class="flex flex-wrap gap-2 mt-3">
                                                    <span class="px-3 py-1 rounded-full bg-white border border-slate-200 text-slate-700 text-xs font-semibold">
                                                        {{ $bookB['category'] ?? 'Tanpa kategori' }}
                                                    </span>

                                                    <span class="px-3 py-1 rounded-full bg-white border border-slate-200 text-slate-700 text-xs font-semibold">
                                                        {{ barter_condition_label($bookB['condition'] ?? null) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="lg:col-span-2 rounded-[24px] bg-slate-50 border border-slate-100 p-5">
                                        <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold mb-4">
                                            Pengiriman ke User
                                        </p>

                                        <form action="{{ route('admin.literaplus.barter.ship', $transaction['id']) }}" method="POST" class="space-y-4">
                                            @csrf

                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                                                        Resi ke User A
                                                    </label>

                                                    <input
                                                        type="text"
                                                        name="tracking_to_user_a"
                                                        value="{{ $transaction['tracking_to_user_a'] ?? '' }}"
                                                        placeholder="Contoh: JNE123456"
                                                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium focus:outline-none focus:ring-4 focus:ring-slate-100"
                                                    >
                                                </div>

                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                                                        Resi ke User B
                                                    </label>

                                                    <input
                                                        type="text"
                                                        name="tracking_to_user_b"
                                                        value="{{ $transaction['tracking_to_user_b'] ?? '' }}"
                                                        placeholder="Contoh: JNT123456"
                                                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium focus:outline-none focus:ring-4 focus:ring-slate-100"
                                                    >
                                                </div>
                                            </div>

                                            <button
                                                type="submit"
                                                class="inline-flex items-center justify-center px-5 py-3 rounded-full font-semibold transition {{ $canShip ? 'bg-slate-950 text-white hover:bg-black' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}"
                                                @disabled(!$canShip)
                                            >
                                                Simpan Resi & Kirim
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <aside class="rounded-[24px] bg-slate-50 border border-slate-100 p-5">
                                    <div class="mb-5 rounded-2xl bg-white border border-slate-200 p-4">
                                        <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold mb-2">
                                            Biaya Layanan
                                        </p>

                                        <p class="text-2xl font-semibold text-slate-950">
                                            Rp{{ number_format($serviceFee, 0, ',', '.') }}
                                        </p>

                                        <div class="mt-3">
                                            <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-full border text-xs font-semibold {{ barter_payment_class($paymentStatus) }}">
                                                {{ barter_payment_label($paymentStatus) }}
                                            </span>
                                        </div>

                                        @if($isPaid)
                                            <p class="text-sm text-emerald-700 mt-3 leading-relaxed">
                                                Fee sudah dibayar. Admin dapat memproses transaksi barter.
                                            </p>

                                            @if(!empty($transaction['payment_reference']))
                                                <p class="text-xs text-slate-400 mt-2 break-all">
                                                    Ref: {{ $transaction['payment_reference'] }}
                                                </p>
                                            @endif
                                        @else
                                            <p class="text-sm text-orange-700 mt-3 leading-relaxed">
                                                Fee belum dibayar. Admin belum bisa menandai buku diterima atau mengirim buku ke user.
                                            </p>
                                        @endif
                                    </div>
                                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold mb-4">
                                        Aksi Admin
                                    </p>

                                    <div class="space-y-3">
                                        <form action="{{ route('admin.literaplus.barter.book-a-received', $transaction['id']) }}" method="POST">
                                            @csrf

                                            <button
                                                type="submit"
                                                class="w-full inline-flex items-center justify-center px-5 py-3 rounded-full font-semibold transition {{ ($isPaid && !$bookAReceived && !in_array($status, ['completed', 'cancelled'])) ? 'bg-slate-950 text-white hover:bg-black' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}"
                                                @disabled(!$isPaid || $bookAReceived || in_array($status, ['completed', 'cancelled']))
                                            >
                                                {{ $bookAReceived ? 'Buku A Sudah Diterima' : 'Tandai Buku A Diterima' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.literaplus.barter.book-b-received', $transaction['id']) }}" method="POST">
                                            @csrf

                                            <button
                                                type="submit"
                                                class="w-full inline-flex items-center justify-center px-5 py-3 rounded-full font-semibold transition {{ ($isPaid && !$bookBReceived && !in_array($status, ['completed', 'cancelled'])) ? 'bg-slate-950 text-white hover:bg-black' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}"
                                                @disabled(!$isPaid || $bookBReceived || in_array($status, ['completed', 'cancelled']))
                                            >
                                                {{ $bookBReceived ? 'Buku B Sudah Diterima' : 'Tandai Buku B Diterima' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.literaplus.barter.complete', $transaction['id']) }}" method="POST">
                                            @csrf

                                            <button
                                                type="submit"
                                                class="w-full inline-flex items-center justify-center px-5 py-3 rounded-full font-semibold transition {{ $canComplete ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}"
                                                @disabled(!$canComplete)
                                            >
                                                Selesaikan Transaksi
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.literaplus.barter.cancel', $transaction['id']) }}" method="POST" onsubmit="return confirm('Yakin mau membatalkan transaksi barter ini?')">
                                            @csrf

                                            <button
                                                type="submit"
                                                class="w-full inline-flex items-center justify-center px-5 py-3 rounded-full font-semibold transition {{ $canCancel ? 'bg-red-50 text-red-600 border border-red-100 hover:bg-red-100' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}"
                                                @disabled(!$canCancel)
                                            >
                                                Batalkan Transaksi
                                            </button>
                                        </form>
                                    </div>

                                    <div class="mt-5 rounded-2xl bg-white border border-slate-200 p-4">
                                        <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold mb-2">
                                            Flow
                                        </p>

                                        <p class="text-sm text-slate-500 leading-relaxed">
                                            Tandai kedua buku diterima, input resi pengiriman, lalu selesaikan transaksi setelah proses pengiriman berjalan.
                                        </p>
                                    </div>
                                </aside>
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif
        </div>
    </div>
</x-app-layout>