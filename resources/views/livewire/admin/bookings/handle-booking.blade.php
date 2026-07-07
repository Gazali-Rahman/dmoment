<div>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-medium text-anthro-ink">Penugasan & Histori Pesanan</h2>
            <p class="text-sm text-anthro-ink-muted mt-1">Kelola tim yang bertanggung jawab untuk menangani acara ini.</p>
        </div>
        <a href="{{ route('admin.reports.booking') }}" class="inline-flex items-center text-sm font-medium text-anthro-ink-muted hover:text-anthro-primary transition-colors">
            <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Laporan
        </a>
    </div>

    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-50 text-green-800 rounded-md border border-green-200">
            {{ session('message') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Detail Pesanan -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-lg shadow-card border border-anthro-border overflow-hidden">
                <div class="px-5 py-4 border-b border-anthro-border bg-anthro-surface-1">
                    <h3 class="text-lg font-medium text-anthro-ink">Info Pesanan</h3>
                </div>
                <div class="p-5 space-y-4 text-sm">
                    <div>
                        <span class="block text-anthro-ink-muted text-xs uppercase tracking-wider mb-1">Nama Klien / Pemesan</span>
                        <span class="font-medium text-anthro-ink">{{ $booking->client_name ?? $booking->user->name }}</span>
                        <span class="text-xs text-anthro-ink-muted ml-1">({{ $booking->user->email }})</span>
                    </div>
                    <div>
                        <span class="block text-anthro-ink-muted text-xs uppercase tracking-wider mb-1">Tanggal Acara</span>
                        <span class="font-medium text-anthro-ink">{{ $booking->event_date->format('d M Y') }}</span>
                    </div>
                    <div>
                        <span class="block text-anthro-ink-muted text-xs uppercase tracking-wider mb-1">Paket Utama</span>
                        <span class="font-medium text-anthro-ink">
                            @foreach($booking->packages as $p)
                                {{ $p->name }}@if(!$loop->last), @endif
                            @endforeach
                        </span>
                    </div>
                    <div>
                        <span class="block text-anthro-ink-muted text-xs uppercase tracking-wider mb-1">Lokasi Acara</span>
                        <span class="font-medium text-anthro-ink block">{{ $booking->location_address ?? '-' }}</span>
                        @if($booking->location_maps_link)
                            <a href="{{ $booking->location_maps_link }}" target="_blank" class="inline-flex items-center text-anthro-primary hover:text-anthro-primary-hover mt-1 text-sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                Buka Google Maps
                            </a>
                        @endif
                    </div>
                    <div>
                        <span class="block text-anthro-ink-muted text-xs uppercase tracking-wider mb-1">Status</span>
                        @if($booking->status == 'pending')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Menunggu Pembayaran</span>
                        @elseif($booking->status == 'dp_paid')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">DP Terbayar</span>
                        @elseif($booking->status == 'completed')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Lunas / Selesai</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Dibatalkan</span>
                        @endif
                    </div>
                </div>
                <div class="px-5 py-4 border-t border-anthro-border bg-gray-50 flex justify-center">
                    <button wire:click="$dispatch('openInvoiceModal', { url: '{{ route('admin.invoice', $booking->id) }}' })" class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                        <svg class="mr-2 h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        Lihat Invoice Penuh
                    </button>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Tim Penanggung Jawab & Link Drive -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Form Input Google Drive -->
            <div class="bg-white rounded-lg shadow-card border border-anthro-border overflow-hidden">
                <div class="px-5 py-4 border-b border-anthro-border bg-anthro-surface-1">
                    <h3 class="text-lg font-medium text-anthro-ink">Sortir Foto Google Drive</h3>
                    <p class="text-xs text-anthro-ink-muted mt-1">Masukkan Link Folder Google Drive untuk mengizinkan klien menyortir foto.</p>
                </div>
                <div class="p-5">
                    <form wire:submit="saveGDriveFolder">
                        <div>
                            <label for="gdrive_folder" class="block text-sm font-medium text-anthro-ink mb-1">Link Folder Google Drive (Atau Folder ID)</label>
                            <div class="flex">
                                <input type="text" wire:model="gdrive_folder_id" id="gdrive_folder" placeholder="https://drive.google.com/drive/folders/1A2B3C..." class="shadow-sm focus:ring-anthro-primary focus:border-anthro-primary block w-full sm:text-sm border-gray-300 rounded-l-md text-anthro-ink bg-anthro-canvas/50">
                                <button type="submit" class="bg-anthro-primary text-white px-4 py-2 rounded-r-md text-sm font-medium hover:bg-anthro-primary-hover transition-colors shadow-sm whitespace-nowrap">
                                    Simpan Link
                                </button>
                            </div>
                            @error('gdrive_folder_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        
                        @if($booking->selection_status)
                            <div class="mt-4 p-3 bg-blue-50 rounded-md border border-blue-100 flex justify-between items-center">
                                <div>
                                    <span class="text-xs font-semibold text-blue-800 uppercase">Status Sortir Klien:</span>
                                    <span class="text-sm font-medium text-blue-900 ml-2">
                                        @if($booking->selection_status == 'pending')
                                            Belum Dimulai
                                        @elseif($booking->selection_status == 'selecting')
                                            Sedang Memilih...
                                        @elseif($booking->selection_status == 'completed')
                                            Selesai Disortir
                                        @endif
                                    </span>
                                </div>
                                @if($booking->selection_status == 'completed' && $booking->gdrive_selected_folder_id)
                                    <a href="https://drive.google.com/drive/folders/{{ $booking->gdrive_selected_folder_id }}" target="_blank" class="text-xs font-medium bg-blue-600 text-white px-3 py-1.5 rounded hover:bg-blue-700">Buka Folder Hasil</a>
                                @endif
                            </div>
                        @endif
                    </form>
                </div>
            </div>
            
            <!-- Form Penugasan -->
            <div class="bg-white rounded-lg shadow-card border border-anthro-border overflow-hidden">
                <div class="px-5 py-4 border-b border-anthro-border bg-anthro-surface-1">
                    <h3 class="text-lg font-medium text-anthro-ink">Tugaskan Tim / Staf</h3>
                </div>
                <div class="p-5">
                    <form wire:submit="assignHandler">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="selected_user_id" class="block text-sm font-medium text-anthro-ink mb-1">Pilih Staf</label>
                                <select wire:model="selected_user_id" id="selected_user_id" class="shadow-sm focus:ring-anthro-primary focus:border-anthro-primary block w-full sm:text-sm border-gray-300 rounded-md text-anthro-ink bg-anthro-canvas/50">
                                    <option value="">-- Pilih Staf Operasional --</option>
                                    @foreach($operationalUsers as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->roles->pluck('name')->join(', ') }})</option>
                                    @endforeach
                                </select>
                                @error('selected_user_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="notes" class="block text-sm font-medium text-anthro-ink mb-1">Tugas / Peran (Opsional)</label>
                                <input type="text" wire:model="notes" id="notes" placeholder="Misal: Fotografer Utama" class="shadow-sm focus:ring-anthro-primary focus:border-anthro-primary block w-full sm:text-sm border-gray-300 rounded-md text-anthro-ink bg-anthro-canvas/50">
                                @error('notes') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div class="mt-4 flex justify-end">
                            <button type="submit" class="bg-anthro-primary text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-anthro-primary-hover transition-colors shadow-sm">
                                Tambahkan Tim
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabel Riwayat Penugasan -->
            <div class="bg-white rounded-lg shadow-card border border-anthro-border overflow-hidden">
                <div class="px-5 py-4 border-b border-anthro-border bg-anthro-surface-1">
                    <h3 class="text-lg font-medium text-anthro-ink">Riwayat Tim yang Ditugaskan</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-anthro-ink-muted uppercase tracking-wider">Nama Staf</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-anthro-ink-muted uppercase tracking-wider">Tugas / Catatan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-anthro-ink-muted uppercase tracking-wider">Ditugaskan Oleh</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-anthro-ink-muted uppercase tracking-wider">Waktu Penugasan</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-anthro-ink-muted uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($booking->bookingHandlers as $handler)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $handler->user->name ?? 'User Dihapus' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $handler->notes ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $handler->assigner->name ?? 'Sistem' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $handler->created_at->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button wire:click="removeHandler({{ $handler->id }})" wire:confirm="Yakin ingin membatalkan penugasan staf ini?" class="text-red-600 hover:text-red-900 px-2 py-1">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
                                        Belum ada staf yang ditugaskan ke pesanan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Alpine / Livewire Modal untuk Invoice Penuh -->
    <div x-data="{ open: false, url: '' }" 
         @open-invoice-modal.window="open = true; url = $event.detail.url"
         x-show="open" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         style="display: none;"
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            
            <div x-show="open" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" 
                 @click="open = false" 
                 aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="open" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                
                <div class="bg-white px-4 py-3 border-b border-anthro-border flex justify-between items-center">
                    <h3 class="text-lg leading-6 font-medium text-anthro-ink" id="modal-title">
                        Detail Invoice
                    </h3>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <div class="bg-gray-100 p-4 h-[75vh]">
                    <iframe :src="url" class="w-full h-full rounded shadow-inner border border-gray-200"></iframe>
                </div>
                
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-anthro-border">
                    <button @click="open = false" type="button" class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
