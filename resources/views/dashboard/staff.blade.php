<x-app-layout>
    <style>
        .mesh-gradient {
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(192, 132, 252, 0.15) 0px, transparent 50%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .task-row:hover {
            background: rgba(255, 255, 255, 0.6);
            transform: translateX(8px);
        }
    </style>

    <div class="min-h-screen mesh-gradient"> 
        <x-slot name="header">
            <div class="flex items-center justify-between py-2">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gradient-to-br from-indigo-600 to-purple-700 rounded-2xl shadow-xl shadow-indigo-200">
                        <svg class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M2 4l3 12h14l3-12-6 7-4-7-4 7-6-7zm3 16h14" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-black text-2xl text-slate-800 tracking-tight uppercase leading-none">
                            {{ __('Staff Dashboard') }}
                        </h2>
                        <p class="text-[11px] font-bold text-indigo-600 tracking-[0.25em] uppercase mt-1">Operasional Logistik</p>
                    </div>
                </div>
            </div>
        </x-slot>

        <div class="py-10">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                @if(session('success'))
                    <div class="mb-4 p-4 bg-emerald-100 text-emerald-700 rounded-2xl font-bold text-sm border border-emerald-200">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-4 bg-rose-100 text-rose-700 rounded-2xl font-bold text-sm border border-rose-200">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <div class="glass-card rounded-[40px] shadow-2xl overflow-hidden border border-white">
                        <div class="p-8 border-b border-indigo-50 flex items-center space-x-3 bg-indigo-50/30">
                            <div class="p-2 bg-blue-500 rounded-xl shadow-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h3 class="font-black text-lg text-slate-800 tracking-tight">Ready to Pickup</h3>
                        </div>

                        <div class="p-6 space-y-4">
                            @forelse($pickups as $item)
                                <div class="task-row p-4 rounded-3xl transition-all duration-300">
                                    <div class="flex justify-between items-center text-left">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-10 h-10 rounded-2xl bg-blue-100 flex items-center justify-center text-blue-600 font-black text-xs">
                                                {{ strtoupper(substr($item->user->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <p class="font-black text-slate-800 text-sm">{{ $item->user->name }}</p>
                                                <p class="text-[11px] font-bold text-slate-400">{{ $item->clothe->character_name }} (Size: {{ $item->size }})</p>
                                                
                                                @if($item->status_payment == 'settlement')
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-black bg-emerald-100 text-emerald-600 uppercase tracking-tighter mt-1">LUNAS</span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-black bg-rose-100 text-rose-600 uppercase tracking-tighter mt-1 animate-pulse">BELUM BAYAR</span>
                                                @endif
                                            </div>
                                        </div>

                                        <form action="{{ route('rentals.updateStatus', $item->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status_barang" value="picked_up">
                                            <button type="submit" 
                                                @if($item->status_payment !== 'settlement') disabled @endif
                                                class="px-5 py-2 rounded-2xl text-[10px] font-black uppercase tracking-tighter shadow-lg transition-all 
                                                {{ $item->status_payment == 'settlement' ? 'bg-blue-600 hover:bg-blue-700 text-white active:scale-95' : 'bg-slate-200 text-slate-400 cursor-not-allowed shadow-none' }}">
                                                Confirm Pickup
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="py-10 text-center text-slate-400 font-bold text-xs uppercase tracking-widest italic">No items to pickup</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="glass-card rounded-[40px] shadow-2xl overflow-hidden border border-white">
                        <div class="p-8 border-b border-emerald-50 flex items-center space-x-3 bg-emerald-50/30">
                            <div class="p-2 bg-emerald-500 rounded-xl shadow-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2z"></path></svg>
                            </div>
                            <h3 class="font-black text-lg text-slate-800 tracking-tight">Pending Returns</h3>
                        </div>

                        <div class="p-6 space-y-4">
                            @forelse($returns as $item)
                                <div class="task-row p-4 rounded-3xl transition-all duration-300">
                                    <div class="flex justify-between items-center text-left">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-10 h-10 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 font-black text-xs">
                                                {{ strtoupper(substr($item->user->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <p class="font-black text-slate-800 text-sm">{{ $item->user->name }}</p>
                                                <p class="text-[11px] font-bold text-slate-400">{{ $item->clothe->character_name }}</p>
                                            </div>
                                        </div>
                                        <form action="{{ route('rentals.updateStatus', $item->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status_barang" value="returned">
                                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-2 rounded-2xl text-[10px] font-black uppercase tracking-tighter shadow-lg transition-all active:scale-95">
                                                Confirm Returned
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="py-10 text-center text-slate-400 font-bold text-xs uppercase tracking-widest italic">No pending returns</div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>