<div>
    <x-navbar />

    <main class="py-12 bg-anthro-canvas min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-anthro-ink font-abigail">Pilih Foto Pilihanmu</h1>
                    <p class="mt-2 text-anthro-ink-muted">Pesanan: {{ $booking->packages->first()->name ?? 'Paket Kustom' }} ({{ $booking->event_date->format('d M Y') }})</p>
                </div>
                <div>
                    <a href="{{ route('dashboard') }}" class="text-anthro-primary hover:text-anthro-primary-hover font-medium flex items-center">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>

            <!-- Pesan Error -->
            @if ($errorMessage)
                <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-8 text-center shadow-card">
                    <svg class="mx-auto h-12 w-12 text-red-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <h3 class="text-lg font-medium text-red-800">Tidak Dapat Memuat Foto</h3>
                    <p class="text-red-600 mt-2">{{ $errorMessage }}</p>
                    <p class="text-red-500 text-sm mt-4">Silakan hubungi tim kami jika kendala berlanjut.</p>
                </div>
            @else
                
                @if($booking->selection_status == 'completed')
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-8 text-center shadow-card">
                        <svg class="mx-auto h-12 w-12 text-green-500 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <h3 class="text-xl font-medium text-green-800">Pemilihan Selesai</h3>
                        <p class="text-green-700 mt-2">Anda telah menyelesaikan proses pemilihan foto untuk pesanan ini.</p>
                        @if($booking->gdrive_selected_folder_id)
                            <a href="https://drive.google.com/drive/folders/{{ $booking->gdrive_selected_folder_id }}" target="_blank" class="mt-4 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700">
                                Buka Folder Foto Pilihan
                            </a>
                        @endif
                    </div>
                @else
                    <!-- Status & Progress -->
                    <div class="bg-white rounded-lg shadow-card border border-anthro-border p-4 mb-8 sticky top-4 z-10 flex flex-col md:flex-row items-center justify-between gap-4">
                        <div>
                            <span class="text-sm text-anthro-ink-muted">Foto Terpilih:</span>
                            <span class="text-xl font-bold text-anthro-primary ml-2">{{ count($selectedFiles) }} <span class="text-sm font-normal text-anthro-ink-muted">/ {{ $limit > 0 ? $limit : 'Tak Terbatas' }}</span></span>
                        </div>
                        
                        <div class="flex items-center gap-4 w-full md:w-auto">
                            @error('limit') <span class="text-red-500 text-sm font-medium">{{ $message }}</span> @enderror
                            
                            <button wire:click="saveSelection" 
                                    wire:loading.attr="disabled"
                                    wire:confirm="Yakin dengan pilihan ini? Anda tidak bisa mengubahnya setelah disimpan."
                                    class="w-full md:w-auto bg-anthro-ink text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-anthro-ink-muted transition-colors disabled:opacity-50">
                                <span wire:loading.remove wire:target="saveSelection">Simpan Pilihan</span>
                                <span wire:loading wire:target="saveSelection">Memproses...</span>
                            </button>
                        </div>
                    </div>

                    @if($loading)
                        <!-- Loading State -->
                        <div class="flex flex-col items-center justify-center py-20">
                            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-anthro-primary"></div>
                            <p class="mt-4 text-anthro-ink-muted animate-pulse">Mencari folder di Google Drive...</p>
                        </div>
                    @else
                        @if(count($files) > 0)
                            @php
                                // Siapkan array URL yang sudah dimodifikasi resolusinya ke HD (s600)
                                $imageUrls = collect($files)->map(function($f) {
                                    return isset($f['thumbnailLink']) ? str_replace('=s220', '=s600', $f['thumbnailLink']) : '';
                                })->filter()->values()->toJson();
                            @endphp

                            <!-- Alpine.js Progressive Preloader -->
                            <div x-data="galleryPreloader({{ $imageUrls }})">
                                
                                <!-- STATE 1: LOADING SCREEN -->
                                <div x-show="!isComplete" x-transition.opacity.duration.500ms class="flex flex-col items-center justify-center py-32 space-y-6">
                                    <svg class="animate-spin h-12 w-12 text-anthro-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <div class="text-center">
                                        <h2 class="text-2xl font-bold font-abigail text-anthro-ink">Mempersiapkan Galeri...</h2>
                                        <p class="text-anthro-ink-muted mt-2 text-sm max-w-md mx-auto">Kami sedang memuat <span x-text="total"></span> foto beresolusi tinggi ke memori perangkat Anda agar proses pemilihan terasa sangat mulus.</p>
                                    </div>
                                    
                                    <!-- Progress Bar -->
                                    <div class="w-full max-w-md bg-gray-200 rounded-full h-4 overflow-hidden shadow-inner mt-4">
                                         <div class="bg-anthro-primary h-full transition-all duration-300 ease-out" :style="`width: ${progress}%`"></div>
                                    </div>
                                    <p class="text-sm font-semibold text-anthro-primary">
                                        <span x-text="loaded"></span> / <span x-text="total"></span> Foto Siap
                                    </p>
                                </div>

                                <!-- STATE 2: GALLERY SCREEN -->
                                <div x-show="isComplete" style="display: none;" x-transition.opacity.duration.1000ms>
                                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                                        @foreach($files as $index => $file)
                                            <div wire:click="toggleSelection('{{ $file['id'] }}')" 
                                                 class="relative group cursor-pointer aspect-square rounded-lg overflow-hidden border-2 transition-all duration-200 {{ in_array($file['id'], $selectedFiles) ? 'border-anthro-primary shadow-lg scale-95' : 'border-transparent shadow-card hover:border-anthro-border hover:opacity-90' }}">
                                                
                                                @if(isset($file['thumbnailLink']))
                                                    <img src="{{ str_replace('=s220', '=s600', $file['thumbnailLink']) }}" 
                                                         alt="{{ $file['name'] }}" 
                                                         class="w-full h-full object-cover"
                                                         referrerpolicy="no-referrer"
                                                         onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'100%\' height=\'100%\' fill=\'%23f3f4f6\'><rect width=\'100%\' height=\'100%\'/><text x=\'50%\' y=\'50%\' font-family=\'sans-serif\' font-size=\'14\' fill=\'%239ca3af\' text-anchor=\'middle\' dominant-baseline=\'middle\'>Gagal Dimuat</text></svg>'">
                                                @else
                                                    <div class="w-full h-full bg-gray-100 flex flex-col items-center justify-center p-4 text-center">
                                                        <svg class="w-8 h-8 text-gray-300 animate-pulse mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                        <span class="text-[10px] text-gray-400 font-medium uppercase tracking-wide">Proses Google</span>
                                                    </div>
                                                @endif
                                                
                                                <!-- Overlay Checkbox -->
                                                <div class="absolute inset-0 bg-transparent transition-opacity duration-200 {{ in_array($file['id'], $selectedFiles) ? 'bg-anthro-primary/20' : 'group-hover:bg-anthro-ink/10' }}">
                                                    <div class="absolute top-2 right-2 w-6 h-6 rounded-full border-2 flex items-center justify-center transition-colors {{ in_array($file['id'], $selectedFiles) ? 'bg-anthro-primary border-anthro-primary' : 'border-white/70 bg-black/20 group-hover:border-white' }}">
                                                        @if(in_array($file['id'], $selectedFiles))
                                                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-20 bg-white rounded-lg border border-anthro-border border-dashed">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada foto</h3>
                                <p class="mt-1 text-sm text-gray-500">Folder ini tampaknya kosong atau tidak mengandung file gambar.</p>
                            </div>
                        @endif
                    @endif
                @endif
            @endif
        </div>
    </main>

    <!-- Preloader Script -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('galleryPreloader', (urls) => ({
                urls: urls,
                total: 0,
                loaded: 0,
                progress: 0,
                isComplete: false,
                
                init() {
                    this.total = this.urls.length;
                    if (this.total === 0) {
                        this.isComplete = true;
                        return;
                    }

                    // Sistem Antrean (Batching) untuk mencegah browser timeout/kewalahan
                    const batchSize = 15; // Download 15 gambar sekaligus
                    let currentIndex = 0;
                    const self = this;

                    function loadNextBatch() {
                        let toLoad = Math.min(batchSize, self.total - currentIndex);
                        if (toLoad === 0) return;

                        let batchLoadedCount = 0;

                        for (let i = 0; i < toLoad; i++) {
                            const img = new Image();
                            img.referrerPolicy = "no-referrer"; // Bypass Google Anti-Hotlink
                            const url = self.urls[currentIndex++];
                            
                            img.onload = img.onerror = () => {
                                self.loaded++;
                                self.progress = Math.round((self.loaded / self.total) * 100);
                                batchLoadedCount++;

                                if (self.loaded >= self.total) {
                                    setTimeout(() => { self.isComplete = true; }, 600);
                                } else if (batchLoadedCount === toLoad) {
                                    // Jika satu batch (15) selesai, lanjut ke batch berikutnya!
                                    loadNextBatch();
                                }
                            };
                            img.src = url;
                        }
                    }

                    // Mulai jalankan batch pertama
                    loadNextBatch();
                }
            }));
        });
    </script>
</div>
