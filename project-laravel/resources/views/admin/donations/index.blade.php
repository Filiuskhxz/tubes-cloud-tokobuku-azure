<x-app-layout>
    @php
        $donationItems = collect($donations ?? []);

        $totalDonations = $donationItems->count();
        $pendingDonations = $donationItems->where('status', 'pending')->count();
        $approvedDonations = $donationItems->where('status', 'approved')->count();
        $rejectedDonations = $donationItems->where('status', 'rejected')->count();

        $statusLabel = [
            'pending' => 'Menunggu Review',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
        ];

        $statusClass = [
            'pending' => 'bg-amber-50 text-amber-700',
            'approved' => 'bg-emerald-50 text-emerald-700',
            'rejected' => 'bg-red-50 text-red-700',
        ];
    @endphp

    <div class="min-h-screen bg-[#F7F5F2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <section class="mb-6">
                <div class="bg-white border border-slate-200 rounded-[28px] shadow-sm px-6 py-6 md:px-7">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                        <div>
                            <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold">
                                Donation Management
                            </p>

                            <h1 class="text-3xl md:text-4xl font-semibold tracking-tight text-slate-950 mt-2">
                                Kelola Donasi Buku
                            </h1>

                            <p class="text-slate-500 mt-2 max-w-2xl leading-relaxed">
                                Review pengajuan donasi buku dari pengguna, setujui donasi, dan berikan poin LiteraPlus.
                            </p>
                        </div>

                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-white border border-slate-200 text-slate-700 font-medium text-sm hover:bg-slate-50 transition">
                            ← Dashboard
                        </a>
                    </div>
                </div>
            </section>

            @if(session('success'))
                <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-4 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @if(!$serviceStatus)
                <div class="mb-6 rounded-2xl bg-amber-50 border border-amber-200 text-amber-700 px-5 py-4 text-sm font-medium">
                    {{ $serviceMessage ?? 'Donation service sedang tidak dapat diakses.' }}
                </div>
            @endif

            <section class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                        Total Donasi
                    </p>
                    <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                        {{ number_format($totalDonations) }}
                    </h2>
                    <p class="text-sm text-slate-500 mt-3">
                        Seluruh pengajuan.
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                        Pending
                    </p>
                    <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                        {{ number_format($pendingDonations) }}
                    </h2>
                    <p class="text-sm text-slate-500 mt-3">
                        Menunggu review.
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                        Disetujui
                    </p>
                    <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                        {{ number_format($approvedDonations) }}
                    </h2>
                    <p class="text-sm text-slate-500 mt-3">
                        Sudah diberi poin.
                    </p>
                </div>

                <div class="bg-slate-950 rounded-[24px] p-5 shadow-sm text-white">
                    <p class="text-xs uppercase tracking-[0.16em] text-white/40 font-semibold">
                        Ditolak
                    </p>
                    <h2 class="text-3xl font-semibold mt-3">
                        {{ number_format($rejectedDonations) }}
                    </h2>
                    <p class="text-sm text-white/50 mt-3">
                        Tidak diproses.
                    </p>
                </div>
            </section>

            <section class="bg-white border border-slate-200 rounded-[28px] shadow-sm overflow-hidden">
                <div class="px-6 md:px-7 py-5 border-b border-slate-100">
                    <h2 class="text-2xl font-semibold tracking-tight text-slate-950">
                        Daftar Pengajuan Donasi
                    </h2>

                    <p class="text-slate-500 mt-1">
                        Total {{ number_format($totalDonations) }} data donasi.
                    </p>
                </div>

                @if($donationItems->count() === 0)
                    <div class="px-7 py-16 text-center">
                        <div class="w-16 h-16 rounded-3xl bg-slate-100 flex items-center justify-center text-3xl mx-auto mb-4">
                            ♻️
                        </div>

                        <h3 class="text-xl font-semibold text-slate-950">
                            Belum Ada Donasi
                        </h3>

                        <p class="text-slate-500 mt-2">
                            Data donasi akan muncul setelah user mengirim pengajuan donasi buku.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 border-b border-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">
                                        Donatur
                                    </th>

                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">
                                        Buku
                                    </th>

                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">
                                        Status
                                    </th>

                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">
                                        Poin
                                    </th>

                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em] text-right">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach($donationItems as $donation)
                                    @php
                                        $status = $donation['status'] ?? 'pending';
                                    @endphp

                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="px-6 py-5">
                                            <p class="font-semibold text-slate-950">
                                                {{ $donation['donor_name'] }}
                                            </p>

                                            <p class="text-sm text-slate-500 mt-1">
                                                {{ $donation['donor_email'] }}
                                            </p>

                                            @if(!empty($donation['phone']))
                                                <p class="text-xs text-slate-400 mt-1">
                                                    {{ $donation['phone'] }}
                                                </p>
                                            @endif
                                        </td>

                                        <td class="px-6 py-5 min-w-[280px]">
                                            <p class="font-semibold text-slate-950">
                                                {{ $donation['book_title'] }}
                                            </p>

                                            <div class="flex flex-wrap gap-2 mt-2">
                                                <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-medium">
                                                    {{ $donation['category'] }}
                                                </span>

                                                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-medium">
                                                    {{ $donation['condition'] }}
                                                </span>
                                            </div>

                                            @if(!empty($donation['pickup_address']))
                                                <p class="text-sm text-slate-500 mt-3">
                                                    {{ $donation['pickup_address'] }}
                                                </p>
                                            @endif

                                            @if(!empty($donation['description']))
                                                <p class="text-sm text-slate-400 mt-2">
                                                    {{ $donation['description'] }}
                                                </p>
                                            @endif

                                            @if(!empty($donation['rejection_reason']))
                                                <p class="text-sm text-red-500 mt-2">
                                                    Alasan ditolak: {{ $donation['rejection_reason'] }}
                                                </p>
                                            @endif
                                        </td>

                                        <td class="px-6 py-5">
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $statusClass[$status] ?? 'bg-slate-100 text-slate-600' }}">
                                                {{ $statusLabel[$status] ?? $status }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-5">
                                            <p class="font-semibold text-slate-950">
                                                {{ number_format($donation['points_awarded']) }}
                                            </p>
                                        </td>

                                        <td class="px-6 py-5">
                                            <div class="flex items-center justify-end gap-2">
                                                @if($status === 'pending')
                                                    <form action="{{ route('admin.donations.approve', $donation['id']) }}" method="POST" class="flex items-center gap-2">
                                                        @csrf
                                                        @method('PATCH')

                                                        <input
                                                            type="number"
                                                            name="points_awarded"
                                                            value="20"
                                                            min="0"
                                                            class="w-20 rounded-full border-slate-200 text-sm px-3 py-2 focus:border-slate-950 focus:ring-slate-950"
                                                        >

                                                        <button type="submit"
                                                                class="px-4 py-2 rounded-full bg-emerald-50 text-emerald-700 text-sm font-medium hover:bg-emerald-100 transition">
                                                            Setujui
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('admin.donations.reject', $donation['id']) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <input type="hidden" name="rejection_reason" value="Donasi belum memenuhi kriteria.">

                                                        <button type="submit"
                                                                onclick="return confirm('Yakin ingin menolak donasi ini?')"
                                                                class="px-4 py-2 rounded-full bg-red-50 text-red-600 text-sm font-medium hover:bg-red-100 transition">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-sm text-slate-400">
                                                        Selesai
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

        </div>
    </div>
</x-app-layout>