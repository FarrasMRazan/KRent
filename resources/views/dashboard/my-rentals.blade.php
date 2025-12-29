<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Outfit:wght@300;400;600;900&display=swap');

        :root {
            --primary: #6366f1;
            --accent: #a855f7;
            --dark: #0f172a;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f8fafc;
        }

        .luxury-text { font-family: 'Outfit', sans-serif; }

        /* Ultra Premium Mesh Background */
        .mesh-gradient { 
            background: #f8fafc; 
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.08) 0px, transparent 50%), 
                radial-gradient(at 100% 0%, rgba(192, 132, 252, 0.08) 0px, transparent 50%); 
            min-height: 100vh;
        }

        /* Glass Card Evolution */
        .glass-card { 
            background: rgba(255, 255, 255, 0.6); 
            backdrop-filter: blur(20px) saturate(180%); 
            border: 1px solid rgba(255, 255, 255, 0.7);
            transition: all 0.5s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .glass-card:hover {
            transform: translateY(-8px) scale(1.01);
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 30px 60px -12px rgba(15, 23, 42, 0.12);
        }

        /* Animated Logo Monogram */
        .logo-sphere {
            position: relative;
            width: 45px;
            height: 45px;
            background: var(--dark);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .logo-sphere::before {
            content: '';
            position: absolute;
            inset: -50%;
            background: conic-gradient(from 0deg, transparent, var(--primary), var(--accent), transparent);
            animation: rotate 4s linear infinite;
        }

        .logo-sphere::after {
            content: '';
            position: absolute;
            inset: 2px;
            background: var(--dark);
            border-radius: 12px;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 8px 20px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.15em;
        }

        .status-settlement { background: #ecfdf5; color: #059669; border: 1px solid #10b98130; }
        .status-pending { background: #fff7ed; color: #ea580c; border: 1px solid #f9731630; }

        /* Animation Reveal */
        .reveal-up {
            opacity: 0;
            animation: revealUp 1s cubic-bezier(0.19, 1, 0.22, 1) forwards;
        }

        @keyframes revealUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .img-container {
            position: relative;
            perspective: 1000px;
        }

        .img-container img {
            transition: transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .glass-card:hover img {
            transform: rotateY(-10deg) scale(1.1);
        }
    </style>

    <div class="mesh-gradient py-16 px-4 md:px-8">
        <div class="max-w-5xl mx-auto">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-10 mb-20 reveal-up">
                <div class="flex items-center gap-6">
                    <div class="logo-sphere shadow-2xl">
                        <span class="relative z-10 text-white font-black text-xl luxury-text">K</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="h-[2px] w-6 bg-indigo-600"></span>
                            <p class="text-[9px] font-black text-indigo-600 uppercase tracking-[0.4em]">Transactions</p>
                        </div>
                        <h2 class="text-4xl font-black text-slate-900 tracking-tighter luxury-text uppercase">
                            MY <span class="text-indigo-600">HISTORY</span>
                        </h2>
                    </div>
                </div>
                
                <a href="{{ route('dashboard') }}" class="group flex items-center gap-3 px-8 py-4 bg-white rounded-2xl text-[11px] font-black uppercase tracking-widest text-slate-600 hover:text-indigo-600 transition-all shadow-sm border border-slate-100 hover:border-indigo-100">
                    <svg class="w-4 h-4 transform group-hover:-translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Archive
                </a>
            </div>

            <div class="space-y-10">
                @forelse ($rentals as $rental)
                    <div class="glass-card rounded-[48px] p-2 md:p-4 reveal-up" style="animation-delay: {{ $loop->index * 0.1 }}s">
                        <div class="bg-white/40 rounded-[42px] p-6 md:p-8 flex flex-col md:flex-row items-center gap-10">
                            
                            <div class="img-container flex-shrink-0">
                                <div class="absolute -inset-4 bg-indigo-500/5 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-all"></div>
                                <div class="relative w-36 h-48 rounded-[32px] overflow-hidden shadow-2xl border-[6px] border-white">
                                    @if($rental->clothe && $rental->clothe->image)
                                        <img src="{{ asset('storage/' . $rental->clothe->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-slate-100 flex items-center justify-center italic text-[10px] text-slate-400">Archived Item</div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex-1 text-center md:text-left">
                                <div class="inline-flex items-center gap-3 px-3 py-1 bg-indigo-50 rounded-full mb-4">
                                    <span class="text-[9px] font-black text-indigo-600 uppercase tracking-widest">
                                        {{ $rental->clothe->series_name ?? 'Collection Item' }}
                                    </span>
                                </div>
                                
                                <h3 class="text-3xl font-black text-slate-800 uppercase tracking-tight mb-8 luxury-text leading-none">
                                    {{ $rental->clothe->character_name ?? 'Kostum Telah Dihapus' }}
                                </h3>
                                
                                <div class="flex flex-wrap justify-center md:justify-start gap-5">
                                    <div class="px-6 py-4 bg-white/90 rounded-[24px] shadow-sm border border-white min-w-[110px]">
                                        <p class="text-[8px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Spec</p>
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-black text-slate-900 uppercase">
                                                {{-- Menampilkan Size atau Ukuran secara otomatis --}}
                                                @if($rental->size)
                                                    SIZE {{ $rental->size }}
                                                @elseif($rental->ukuran)
                                                    SIZE {{ $rental->ukuran }}
                                                @else
                                                    {{-- Jika di rental kosong, paksa ambil dari baju aslinya --}}
                                                    {{ $rental->clothe->size ?? 'N/A' }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="px-6 py-4 bg-white/90 rounded-[24px] shadow-sm border border-white min-w-[150px]">
                                        <p class="text-[8px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Total Paid</p>
                                        <p class="text-sm font-black text-indigo-600">
                                            IDR {{ number_format($rental->total_price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col items-center md:items-end gap-8 min-w-[220px] border-t md:border-t-0 md:border-l border-slate-200/60 pt-8 md:pt-0 md:pl-12">
                                <div class="text-center md:text-right">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-3">Billing Status</p>
                                    <div class="status-badge {{ $rental->status_payment === 'settlement' ? 'status-settlement' : 'status-pending' }}">
                                        {{ $rental->status_payment === 'settlement' ? '• Settlement' : '• Waiting' }}
                                    </div>
                                </div>

                                <div class="text-center md:text-right w-full">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-2">Delivery Progress</p>
                                    <p class="text-xs font-black text-slate-700 uppercase tracking-wide mb-3">
                                        {{ str_replace('_', ' ', $rental->status_barang) }}
                                    </p>
                                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden flex">
                                        @php
                                            $progress = 'w-1/4';
                                            if($rental->status_barang == 'dikirim' || $rental->status_barang == 'dalam_perjalanan') $progress = 'w-2/3';
                                            if($rental->status_barang == 'selesai' || $rental->status_barang == 'diterima') $progress = 'w-full';
                                        @endphp
                                        <div class="h-full bg-gradient-to-r from-indigo-500 to-purple-500 transition-all duration-1000 {{ $progress }}"></div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="glass-card rounded-[60px] py-40 text-center reveal-up">
                        <div class="mb-8 opacity-20 flex justify-center">
                            <svg class="w-24 h-24 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-400 uppercase tracking-[0.4em] mb-8 italic">No Transaction Archive</h4>
                        <a href="{{ route('dashboard') }}" class="px-12 py-5 bg-slate-900 text-white rounded-[28px] font-black text-[11px] uppercase tracking-[0.2em] hover:bg-indigo-600 transition-all shadow-2xl hover:-translate-y-1">
                            Explore Collections
                        </a>
                    </div>
                @endforelse
            </div>

            <div class="mt-24 text-center">
                <p class="text-[9px] font-bold text-slate-300 uppercase tracking-[1em]">K.RENT • Quality Assurance • {{ date('Y') }}</p>
            </div>
        </div>
    </div>
</x-app-layout>