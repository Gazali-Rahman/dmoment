<div class="min-h-screen bg-anthro-canvas text-anthro-ink">
    @include('components.navbar')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Profile Header -->
        <div class="bg-white rounded-lg p-8 shadow-card border border-anthro-border mb-8 flex flex-col md:flex-row items-center md:items-start gap-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-anthro-surface-2 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>
            
            <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&color=453d38&background=f4f0ec' }}" referrerpolicy="no-referrer" alt="Profile" class="w-24 h-24 rounded-full border border-anthro-border object-cover z-10">
            
            <div class="text-center md:text-left z-10 mt-2">
                <h1 class="text-3xl font-medium tracking-tight text-anthro-ink">{{ auth()->user()->name }}</h1>
                <p class="text-anthro-ink-muted mt-1">{{ auth()->user()->email }}</p>
                <div class="mt-4 inline-block bg-anthro-surface-1 text-anthro-ink text-[13px] font-medium px-3 py-1 rounded border border-anthro-border">
                    Client Member
                </div>
            </div>
        </div>

        <h2 class="text-[24px] font-medium text-anthro-ink mb-6 flex items-center">
            <svg class="w-6 h-6 mr-3 text-anthro-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Riwayat Pemesanan
        </h2>

        @error('payment') <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-md text-[15px] border border-red-200">{{ $message }}</div> @enderror

        <div class="space-y-6">
            @forelse($bookings as $booking)
                @php
                    $paidAmount = $booking->payments->where('status', 'settlement')->sum('amount');
                    $remaining = max(0, $booking->total_price - $paidAmount);
                    
                    $statusColor = match($booking->status) {
                        'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'dp_paid' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'cancelled' => 'bg-red-50 text-red-700 border-red-200',
                        default => 'bg-amber-50 text-amber-700 border-amber-200'
                    };

                    $statusLabel = match($booking->status) {
                        'completed' => 'Lunas',
                        'dp_paid' => 'DP Terbayar',
                        'cancelled' => 'Dibatalkan',
                        default => 'Menunggu Pembayaran'
                    };
                @endphp
                <div class="bg-white rounded-lg shadow-card border border-anthro-border overflow-hidden transition-colors hover:border-anthro-primary/30">
                    <div class="p-8">
                        <div class="flex flex-col md:flex-row justify-between md:items-center gap-4 border-b border-anthro-border pb-6 mb-6">
                            <div>
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="text-[13px] tracking-wide font-medium text-anthro-ink-muted">ID: #BKG-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    <span class="px-2.5 py-1 rounded text-[12px] font-medium border {{ $statusColor }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                                <h3 class="text-[20px] font-medium text-anthro-ink">
                                    {{ $booking->packages->first()->name ?? 'Paket Kustom' }}
                                </h3>
                                <p class="text-[15px] text-anthro-ink-muted mt-2 flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    Acara: {{ $booking->event_date ? $booking->event_date->format('d M Y') : '-' }}
                                </p>
                            </div>
                            
                            <!-- Actions -->
                            @if($booking->status != 'pending')
                            <div class="flex flex-col sm:flex-row items-center gap-3">
                                @if($booking->gdrive_folder_id)
                                    <a href="{{ route('booking.select-photos', $booking->id) }}" class="flex w-full sm:w-auto items-center justify-center gap-2 px-4 py-2.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-[14px] font-medium rounded-md transition-colors border border-blue-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ $booking->selection_status == 'completed' ? 'Hasil Sortir' : 'Sortir Foto' }}
                                    </a>
                                @endif
                                <button class="flex w-full sm:w-auto items-center justify-center gap-2 px-4 py-2.5 bg-anthro-surface-1 hover:bg-anthro-border text-anthro-ink text-[14px] font-medium rounded-md transition-colors border border-anthro-border">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    Cetak Invoice
                                </button>
                            </div>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <h4 class="text-[15px] font-medium text-anthro-ink mb-4">Detail Tagihan</h4>
                                <div class="space-y-3 text-[14px] text-anthro-ink-muted">
                                    <div class="flex justify-between">
                                        <span>Total Biaya</span>
                                        <span class="font-medium text-anthro-ink">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between text-emerald-600">
                                        <span>Sudah Dibayar</span>
                                        <span class="font-medium">- Rp {{ number_format($paidAmount, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="border-t border-anthro-border pt-3 mt-3 flex justify-between font-medium text-anthro-ink">
                                        <span>Sisa Tagihan</span>
                                        <span class="{{ $remaining > 0 ? 'text-red-600' : 'text-anthro-ink' }}">Rp {{ number_format($remaining, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>

                            @if($booking->addOns->count() > 0)
                            <div>
                                <h4 class="text-[15px] font-medium text-anthro-ink mb-4">Layanan Tambahan</h4>
                                <ul class="text-[14px] text-anthro-ink-muted space-y-2 list-disc list-inside">
                                    @foreach($booking->addOns as $addon)
                                        <li>{{ $addon->name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>
                    </div>

                    @if($booking->status == 'pending' || ($booking->status == 'dp_paid' && $remaining > 0))
                        <div class="bg-anthro-surface-1 p-5 border-t border-anthro-border flex flex-wrap gap-4 justify-end items-center">
                            @if($booking->status == 'pending')
                                <button onclick="confirm('Yakin ingin membatalkan pesanan ini?') || event.stopImmediatePropagation()" wire:click="cancelBooking({{ $booking->id }})" class="px-5 py-2.5 text-red-600 bg-white border border-red-200 hover:bg-red-50 font-medium rounded-md transition-colors text-[14px]">
                                    Batalkan
                                </button>
                                <a href="{{ route('booking.edit', $booking->id) }}" class="px-5 py-2.5 text-anthro-ink bg-white border border-anthro-border hover:bg-anthro-surface-2 font-medium rounded-md transition-colors text-[14px]">
                                    Ubah Rincian
                                </a>
                                <button wire:click="retryBookingPayment({{ $booking->id }})" class="px-6 py-2.5 bg-anthro-ink hover:bg-anthro-ink/90 text-white font-medium rounded-md transition-colors flex items-center justify-center text-[14px]">
                                    <span wire:loading.remove wire:target="retryBookingPayment({{ $booking->id }})">Lanjutkan Pembayaran</span>
                                    <span wire:loading wire:target="retryBookingPayment({{ $booking->id }})" class="flex items-center">
                                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        Memproses...
                                    </span>
                                </button>
                            @elseif($booking->status == 'dp_paid' && $remaining > 0)
                                <a href="{{ route('booking.edit', $booking->id) }}" class="px-5 py-2.5 text-anthro-ink bg-white border border-anthro-border hover:bg-anthro-surface-2 font-medium rounded-md transition-colors text-[14px]">
                                    Ubah Rincian
                                </a>
                                <button wire:click="payRemaining({{ $booking->id }})" wire:loading.attr="disabled" class="px-6 py-2.5 bg-anthro-primary hover:bg-anthro-primary-hover text-white font-medium rounded-md transition-colors flex items-center justify-center text-[14px]">
                                    <span wire:loading.remove wire:target="payRemaining({{ $booking->id }})">Lakukan Pelunasan (Rp {{ number_format($remaining, 0, ',', '.') }})</span>
                                    <span wire:loading wire:target="payRemaining({{ $booking->id }})" class="flex items-center">
                                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Memproses...
                                    </span>
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-lg p-16 shadow-card border border-anthro-border text-center">
                    <div class="w-16 h-16 bg-anthro-surface-1 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-anthro-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    </div>
                    <h3 class="text-[20px] font-medium text-anthro-ink mb-2">Belum Ada Pesanan</h3>
                    <p class="text-anthro-ink-muted mb-8 text-[15px]">Anda belum pernah melakukan pemesanan paket fotografi apa pun.</p>
                    <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 bg-anthro-ink hover:bg-anthro-ink/90 text-white font-medium rounded-md transition-colors text-[15px]">
                        Pesan Sekarang
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('open-snap', (event) => {
            if (typeof snap === 'undefined') {
                alert('Midtrans Snap tidak termuat. Mohon periksa koneksi internet Anda atau coba lagi nanti.');
                return;
            }
            
            snap.pay(event.token, {
                onSuccess: function(result){
                    window.location.reload();
                },
                onPending: function(result){
                    window.location.reload();
                },
                onError: function(result){
                    alert("Pembayaran gagal! " + result.status_message);
                },
                onClose: function(){
                    // user closed popup
                }
            });
        });
    });
</script>
