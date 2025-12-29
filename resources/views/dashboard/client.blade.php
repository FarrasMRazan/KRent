<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;600;900&display=swap');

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

        /* Ultra Premium Mesh Gradient Background */
        .mesh-gradient {
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.12) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(168, 85, 247, 0.08) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(244, 114, 182, 0.06) 0px, transparent 50%);
            background-attachment: fixed;
        }

        /* Enhanced Glassmorphism */
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(25px) saturate(200%);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 20px 50px -12px rgba(15, 23, 42, 0.04);
        }

        /* Abstract Logo Animation */
        .logo-sphere {
            position: relative;
            width: 56px;
            height: 56px;
            background: var(--dark);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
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
            border-radius: 16px;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Premium Input Fields */
        .luxury-input-wrapper {
            transition: all 0.4s ease;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .luxury-input-wrapper:focus-within {
            background: white;
            border-color: rgba(99, 102, 241, 0.2);
            box-shadow: 0 15px 35px -5px rgba(99, 102, 241, 0.1);
            transform: translateY(-2px);
        }

        /* Animations */
        .reveal-up {
            opacity: 0;
            animation: revealUp 1s cubic-bezier(0.19, 1, 0.22, 1) forwards;
        }

        @keyframes revealUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .nav-pill {
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-pill::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-pill:hover::after { width: 20px; }
    </style>

    <div class="min-h-screen mesh-gradient pb-20">
        <div class="max-w-7xl mx-auto pt-16 px-6 lg:px-8">
            
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-10 mb-20 reveal-up">
                <div class="flex items-center gap-6">
                    <div class="group relative">
                        <div class="logo-sphere shadow-2xl group-hover:scale-110">
                            <span class="relative z-10 text-white font-black text-2xl luxury-text">K</span>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-indigo-500 rounded-full border-4 border-white"></div>
                    </div>
                    
                    <div>
                        <h2 class="text-5xl font-black text-slate-900 tracking-[ -0.05em] luxury-text uppercase">
                            K<span class="text-indigo-600">.</span>Rent
                        </h2>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="h-[2px] w-10 bg-gradient-to-r from-indigo-600 to-purple-600"></span>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em]">Place to Rent Costume</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center p-2 bg-white/40 backdrop-blur-md rounded-[32px] border border-white/60 shadow-sm">
                    <a href="{{ route('user.rentals') }}" class="nav-pill px-8 py-3 text-[11px] font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-600">
                        Orders
                    </a>
                    <a href="{{ route('cart.index') }}" class="relative px-10 py-4 bg-slate-900 rounded-[24px] text-[11px] font-bold uppercase tracking-widest text-white shadow-xl hover:bg-indigo-600 transition-all transform hover:-translate-y-1 active:scale-95">
                        <span class="relative z-10 flex items-center gap-2">
                            Bag
                            <span class="bg-white/20 px-2 py-0.5 rounded-full text-[9px]">{{ $cartCount ?? 0 }}</span>
                        </span>
                    </a>
                </div>
            </div>

            <div class="mb-16 reveal-up" style="animation-delay: 0.1s;">
                <div class="glass-panel p-3 rounded-[48px] flex flex-col md:flex-row gap-3 items-center">
                    <div class="relative flex-grow w-full group">
                        <div class="absolute left-8 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" id="ajax-search" 
                               placeholder="Search the collection..." 
                               class="luxury-input-wrapper w-full pl-16 pr-8 py-6 bg-white/40 rounded-[40px] border-none focus:ring-0 text-sm font-semibold text-slate-700 placeholder:text-slate-400">
                    </div>
                    
                    <div class="w-full md:w-80">
                        <div class="relative">
                            <select id="category-dropdown" onchange="filterCategoryAjax(this.value)" 
                                    class="luxury-input-wrapper w-full px-10 py-6 bg-white/40 rounded-[40px] border-none focus:ring-0 text-[11px] font-black uppercase tracking-[0.2em] text-slate-600 cursor-pointer appearance-none">
                                <option value="">All Collections</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            <div class="absolute right-8 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="ajax-target" class="loading-overlay min-h-[500px]">
                @include('dashboard._clothes_grid')
            </div>
        </div>
    </div>

    <script>
        // ... (Script tetap sama dengan fungsi Ajax kamu, hanya tambahkan efek smooth scroll)
        function runAjax() {
            const target = document.getElementById('ajax-target');
            const searchQuery = document.getElementById('ajax-search').value;
            
            target.classList.add('loading-state');
            target.style.opacity = '0.5';

            fetch(`{{ route('dashboard') }}?category=${currentCategory}&search=${searchQuery}`, {
                headers: { "X-Requested-With": "XMLHttpRequest" }
            })
            .then(res => res.text())
            .then(html => {
                setTimeout(() => {
                    target.innerHTML = html;
                    target.style.opacity = '1';
                    target.classList.remove('loading-state');
                    
                    // Re-trigger reveal animations
                    const cards = target.querySelectorAll('.card-animate');
                    cards.forEach((c, i) => {
                        c.style.animation = 'none';
                        c.offsetHeight; // trigger reflow
                        c.style.animation = `revealUp 0.8s cubic-bezier(0.19, 1, 0.22, 1) forwards ${i * 0.05}s`;
                    });
                }, 300);
            });
        }
        // ... sisa script
    </script>
</x-app-layout>