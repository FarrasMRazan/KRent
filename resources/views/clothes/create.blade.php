<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12 bg-gray-50">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
                
                <div class="bg-indigo-600 p-6 text-white flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-black uppercase tracking-wider">Tambah Kostum Baru</h2>
                        <p class="text-indigo-100 text-xs mt-1">Sistem Stok per Ukuran dengan Fitur Smart All-Size</p>
                    </div>
                    <a href="{{ route('clothes.index') }}" class="text-sm bg-indigo-500 hover:bg-indigo-400 px-4 py-2 rounded-xl font-bold transition shadow-sm"> Kembali </a>
                </div>

                <form id="formTambahKostum" class="p-8 space-y-6" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label class="text-xs font-black text-gray-500 uppercase">Nama Karakter</label>
                            <input type="text" name="character_name" required class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 shadow-sm">
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-black text-gray-500 uppercase">Seri Anime/Game</label>
                            <input type="text" name="series_name" required class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 shadow-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label class="text-xs font-black text-gray-500 uppercase">Kategori</label>
                            <select name="category_id" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-black text-gray-500 uppercase">Harga Sewa / Hari (Rp)</label>
                            <input type="number" name="price_per_day" required class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 shadow-sm">
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <label class="text-xs font-black text-gray-500 uppercase tracking-widest">Atur Stok Per Ukuran</label>
                            <button type="button" id="btn-set-all" class="text-[10px] bg-orange-100 text-orange-600 px-3 py-1 rounded-lg font-black uppercase hover:bg-orange-200 transition shadow-sm">
                                ⚡ All Size (Set Semua)
                            </button>
                        </div>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-5 border border-indigo-100 rounded-2xl bg-indigo-50/30">
                            @foreach(['S', 'M', 'L', 'XL'] as $s)
                            <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-sm flex flex-col items-center">
                                <span class="text-[10px] font-black text-indigo-500 uppercase mb-2">Ukuran {{ $s }}</span>
                                <input type="number" 
                                       name="sizes[{{ $s }}]" 
                                       min="0" 
                                       value="0" 
                                       class="size-input w-full text-center border-gray-200 rounded-lg focus:ring-indigo-500 text-sm font-bold"
                                       placeholder="0">
                            </div>
                            @endforeach
                        </div>
                        <p class="text-[10px] text-gray-400 italic mt-1">*Jika diklik All Size, semua ukuran akan diisi dengan jumlah yang sama.</p>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-black text-gray-500 uppercase">Kelengkapan Item</label>
                        <textarea name="include_items" rows="3" placeholder="Contoh: Wig, Kostum, Aksesoris Tangan" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 shadow-sm"></textarea>
                    </div>

                    <div class="p-6 bg-indigo-50 rounded-2xl border-2 border-dashed border-indigo-200 text-center">
                        <label class="cursor-pointer">
                            <div id="preview-container" class="hidden mb-4">
                                <img id="image-preview" src="#" class="mx-auto max-h-48 rounded-lg shadow-md border-4 border-white">
                            </div>
                            <span id="file-label-text" class="text-sm font-bold text-indigo-600 uppercase">Klik Upload Gambar Kostum</span>
                            <input type="file" name="image" id="image-input" required class="hidden" accept="image/*">
                        </label>
                    </div>

                    <button type="submit" id="btnSimpan" class="w-full bg-indigo-600 text-white py-4 rounded-xl font-black uppercase tracking-widest shadow-xl hover:bg-indigo-700 transition-all">
                        🚀 Simpan Kostum & Stok
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // 1. Image Preview
        document.getElementById('image-input').onchange = function (e) {
            const [file] = this.files;
            if (file) {
                document.getElementById('image-preview').src = URL.createObjectURL(file);
                document.getElementById('preview-container').classList.remove('hidden');
                document.getElementById('file-label-text').innerText = "File: " + file.name;
            }
        };

        // 2. Logika Smart All Size (Fill Semua Input)
        document.getElementById('btn-set-all').addEventListener('click', async function() {
            const { value: stockCount } = await Swal.fire({
                title: 'Input Stok All Size',
                text: 'Masukkan jumlah stok yang akan diterapkan ke SEMUA ukuran (S, M, L, XL)',
                input: 'number',
                inputPlaceholder: 'Contoh: 5',
                showCancelButton: true,
                confirmButtonText: 'Terapkan',
                confirmButtonColor: '#4f46e5',
                inputValidator: (value) => {
                    if (!value || value < 0) {
                        return 'Harap masukkan angka yang valid!'
                    }
                }
            });

            if (stockCount) {
                // Cari semua input dengan class 'size-input'
                const inputs = document.querySelectorAll('.size-input');
                inputs.forEach(input => {
                    input.value = stockCount; // Otomatis mengisi semua kotak
                });

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: `Berhasil! Semua ukuran diisi ${stockCount} stok`,
                    showConfirmButton: false,
                    timer: 2000
                });
            }
        });

        // 3. AJAX Submission
        document.getElementById('formTambahKostum').onsubmit = function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSimpan');
            btn.disabled = true;
            btn.innerText = "Processing...";

            let formData = new FormData(this);
            
            fetch("{{ route('clothes.store') }}", {
                method: "POST",
                body: formData,
                headers: { 
                    'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                    'Accept': 'application/json' 
                }
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    let errors = data.errors ? Object.values(data.errors).flat().join("<br>") : "Gagal menyimpan.";
                    Swal.fire('Validasi Gagal', errors, 'error');
                    btn.disabled = false;
                    btn.innerText = "🚀 Simpan Kostum & Stok";
                } else {
                    Swal.fire('Berhasil!', data.message, 'success').then(() => { 
                        window.location.href = "{{ route('clothes.index') }}"; 
                    });
                }
            })
            .catch(error => {
                Swal.fire('Error', 'Gagal terhubung ke server', 'error');
                btn.disabled = false;
                btn.innerText = "🚀 Simpan Kostum & Stok";
            });
        };
    </script>
</x-app-layout>