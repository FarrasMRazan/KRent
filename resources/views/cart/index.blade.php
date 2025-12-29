<x-app-layout>
    @php
        // LOGIKA BARU: Hitung total harga berdasarkan durasi hari setiap item
        $calculatedTotalPrice = 0;
        foreach($cartItems as $item) {
            $start = \Carbon\Carbon::parse($item->start_date);
            $end = \Carbon\Carbon::parse($item->end_date);
            $days = $start->diffInDays($end);
            $days = $days <= 0 ? 1 : $days; // Minimal 1 hari
            $calculatedTotalPrice += ($item->clothe->price_per_day * $days);
        }
    @endphp

    <style>
        .mesh-gradient {
            background-color: #f8fafc;
            background-image:
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(192, 132, 252, 0.1) 0px, transparent 50%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
    </style>

    <div class="min-h-screen mesh-gradient py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex items-end justify-between mb-10">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 uppercase tracking-tighter leading-none">
                        Keranjang <span class="text-indigo-600">Sewa</span>
                    </h2>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2">Hitungan otomatis berdasarkan durasi hari</p>
                </div>
                <a href="{{ route('dashboard') }}"
                    class="text-[10px] font-black text-indigo-600 hover:text-indigo-800 uppercase tracking-widest transition-all">
                    ← Kembali Belanja
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- LIST ITEM DI KERANJANG --}}
                <div class="lg:col-span-2 space-y-4">
                    @forelse($cartItems as $item)
                        @php
                            $start = \Carbon\Carbon::parse($item->start_date);
                            $end = \Carbon\Carbon::parse($item->end_date);
                            $duration = $start->diffInDays($end);
                            $duration = $duration == 0 ? 1 : $duration; 
                            $itemTotal = $item->clothe->price_per_day * $duration;
                        @endphp

                        <div class="glass-card p-6 rounded-[35px] shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col sm:flex-row items-center gap-6 relative overflow-hidden">
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $item->clothe->image) }}"
                                    class="w-28 h-36 object-cover rounded-2xl shadow-lg border-2 border-white transform group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute -top-2 -left-2 bg-indigo-600 text-white text-[8px] font-black px-2 py-1 rounded-lg uppercase shadow-lg">
                                    {{ $item->clothe->category->name ?? 'Kostum' }}
                                </div>
                            </div>

                            <div class="flex-1">
                                <div class="mb-3">
                                    <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-widest mb-1">{{ $item->clothe->series_name }}</p>
                                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">{{ $item->clothe->character_name }}</h3>
                                </div>

                                <div class="grid grid-cols-2 gap-y-2 mb-4">
                                    <div class="flex flex-col">
                                        <span class="text-[8px] font-black text-slate-400 uppercase italic">Ukuran</span>
                                        <span class="text-xs font-black text-slate-700 uppercase">{{ $item->size }}</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[8px] font-black text-slate-400 uppercase italic">Durasi</span>
                                        <span class="text-xs font-black text-indigo-600 uppercase">{{ $duration }} Hari</span>
                                    </div>
                                    <div class="flex flex-col col-span-2">
                                        <span class="text-[8px] font-black text-slate-400 uppercase italic">Rentang Sewa</span>
                                        <span class="text-[10px] font-bold text-slate-600 uppercase">
                                            {{ $start->format('d M') }} - {{ $end->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <div class="text-lg font-black text-slate-800">
                                        Rp {{ number_format($itemTotal, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[9px] text-slate-400 font-bold uppercase italic">
                                        ({{ $duration }} hari sewa)
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col gap-2">
                                <form action="{{ route('cart.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus dari keranjang?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-4 bg-rose-50 text-rose-500 rounded-2xl hover:bg-rose-500 hover:text-white transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="glass-card p-20 rounded-[50px] text-center border-2 border-dashed border-slate-200">
                            <h3 class="text-lg font-black text-slate-800 uppercase">Keranjang Kosong</h3>
                        </div>
                    @endforelse
                </div>

                {{-- RINGKASAN PEMBAYARAN --}}
                <div class="lg:col-span-1">
                    <div class="bg-slate-900 p-8 rounded-[45px] shadow-2xl sticky top-24 text-white overflow-hidden relative">
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-500/20 rounded-full blur-3xl"></div>

                        <h4 class="text-[11px] font-black uppercase tracking-[0.3em] text-indigo-400 mb-8">Ringkasan Pembayaran</h4>

                        <div class="space-y-5 mb-10">
                            <div class="flex justify-between items-center text-sm font-bold">
                                <span class="text-slate-400">Total Kostum</span>
                                <span class="text-slate-100">{{ $cartItems->count() }} Item</span>
                            </div>
                            <div class="pt-5 border-t border-slate-800 flex justify-between items-end">
                                <div>
                                    <p class="text-[9px] font-black text-indigo-400 uppercase tracking-widest mb-1">Total Biaya Sewa</p>
                                    <span class="text-3xl font-black text-white tracking-tighter italic">
                                        Rp {{ number_format($calculatedTotalPrice, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <button id="pay-button" @if ($cartItems->isEmpty()) disabled @endif
                                class="w-full py-5 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl font-black uppercase text-[11px] tracking-[0.2em] hover:scale-[1.03] active:scale-95 transition-all shadow-xl shadow-indigo-500/30 disabled:opacity-50 disabled:cursor-not-allowed">
                                Lanjut Pembayaran (Checkout)
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- SCRIPTS --}}
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <script>
        const payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function () {
            payButton.innerHTML = "Processing...";
            payButton.disabled = true;

            fetch("{{ route('checkout.process') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.snap_token) {
                    window.snap.pay(data.snap_token, {
                        onSuccess: function(result) { window.location.href = "{{ route('user.rentals') }}"; },
                        onPending: function(result) { window.location.href = "{{ route('user.rentals') }}"; },
                        onError: function(result) { 
                            alert("Pembayaran Gagal!"); 
                            payButton.innerHTML = "Lanjut Pembayaran (Checkout)";
                            payButton.disabled = false;
                        },
                        onClose: function() {
                            alert('Anda menutup jendela pembayaran sebelum selesai.');
                            payButton.innerHTML = "Lanjut Pembayaran (Checkout)";
                            payButton.disabled = false;
                        }
                    });
                } else {
                    alert(data.error || 'Gagal mendapatkan token pembayaran');
                    payButton.innerHTML = "Lanjut Pembayaran (Checkout)";
                    payButton.disabled = false;
                }
            });
        });
    </script>
</x-app-layout>