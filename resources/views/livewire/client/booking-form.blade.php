<div class="min-h-screen bg-anthro-canvas py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <a href="{{ route('home') }}"
                class="text-anthro-primary hover:text-anthro-primary-hover flex items-center font-medium transition-colors">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali
            </a>
            <h1 class="text-[40px] leading-tight font-medium tracking-tight text-anthro-ink mt-6">Formulir Pemesanan
            </h1>
            <p class="text-anthro-ink-muted mt-2 text-lg">Lengkapi detail pemesanan untuk paket <span
                    class="font-semibold text-anthro-ink">{{ $package->name }}</span>.</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Left Column: Form -->
            <div class="lg:w-2/3 space-y-12">
                <!-- Client Name -->
                <div class="bg-white p-8 rounded-lg shadow-card border border-anthro-border">
                    <h2 class="text-[24px] font-medium tracking-tight text-anthro-ink mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-3 text-anthro-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Nama Pemesan (Klien)
                    </h2>
                    <input type="text" wire:model="client_name" placeholder="Nama Lengkap..."
                        class="w-full px-4 py-3 rounded-md border border-anthro-border focus:ring-1 focus:ring-anthro-primary focus:border-anthro-primary outline-none transition-colors text-anthro-ink bg-anthro-canvas focus:bg-white">
                    @error('client_name')
                        <span class="text-anthro-primary text-sm mt-2 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Event Date -->
                <div class="bg-white p-8 rounded-lg shadow-card border border-anthro-border">
                    <h2 class="text-[24px] font-medium tracking-tight text-anthro-ink mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-3 text-anthro-primary" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        Tanggal Acara
                    </h2>
                    <div x-data="{
                        initFlatpickr() {
                            flatpickr(this.$refs.datePicker, {
                                locale: 'id',
                                minDate: 'today',
                                disable: @js($disabledDates),
                                dateFormat: 'Y-m-d',
                                onChange: (selectedDates, dateStr, instance) => {
                                    @this.set('event_date', dateStr);
                                }
                            });
                        }
                    }" x-init="initFlatpickr()">
                        <input type="text" x-ref="datePicker" placeholder="Pilih Tanggal Acara..."
                            class="w-full px-4 py-3 rounded-md border border-anthro-border focus:ring-1 focus:ring-anthro-primary focus:border-anthro-primary outline-none transition-colors text-anthro-ink bg-white cursor-pointer" readonly>
                    </div>
                    @error('event_date')
                        <span class="text-anthro-primary text-sm mt-2 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Location Details -->
                <div class="bg-white p-8 rounded-lg shadow-card border border-anthro-border">
                    <h2 class="text-[24px] font-medium tracking-tight text-anthro-ink mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-3 text-anthro-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Detail Lokasi Acara
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-anthro-ink mb-1">Alamat Lengkap (Patokan/Detail)</label>
                            <textarea wire:model="location_address" rows="3" placeholder="Contoh: Gedung Graha Sabha, Lantai 2, Jl. Merdeka No.1" class="w-full px-4 py-3 rounded-md border border-anthro-border focus:ring-1 focus:ring-anthro-primary focus:border-anthro-primary outline-none transition-colors text-anthro-ink bg-anthro-canvas focus:bg-white"></textarea>
                            @error('location_address') <span class="text-anthro-primary text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-anthro-ink mb-1">Link Google Maps (URL)</label>
                            <input type="url" wire:model="location_maps_link" placeholder="https://maps.google.com/..." class="w-full px-4 py-3 rounded-md border border-anthro-border focus:ring-1 focus:ring-anthro-primary focus:border-anthro-primary outline-none transition-colors text-anthro-ink bg-anthro-canvas focus:bg-white">
                            @error('location_maps_link') <span class="text-anthro-primary text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- Add-Ons -->
                <div class="bg-white p-8 rounded-lg shadow-card border border-anthro-border">
                    <h2 class="text-[24px] font-medium tracking-tight text-anthro-ink mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-3 text-anthro-primary" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Layanan Tambahan (Add-Ons)
                    </h2>
                    <div class="grid grid-cols-1 gap-4">
                        @foreach ($addons_list as $addon)
                            <label
                                class="flex items-start p-5 border {{ $selected_addons[$addon->id] ? 'border-anthro-primary bg-anthro-surface-1' : 'border-anthro-border bg-white' }} rounded-md cursor-pointer hover:bg-anthro-surface-1 transition-colors duration-240">
                                <div class="flex-shrink-0 mt-1">
                                    <input type="checkbox" wire:model.live="selected_addons.{{ $addon->id }}"
                                        class="w-5 h-5 text-anthro-primary border-anthro-border rounded focus:ring-anthro-primary transition-colors">
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="font-medium text-anthro-ink">{{ $addon->name }}</p>
                                    <p class="text-[15px] text-anthro-ink-muted mt-1 mb-2">{{ $addon->description }}</p>
                                    <p class="text-[15px] font-medium text-anthro-ink">Rp
                                        {{ number_format($addon->price, 0, ',', '.') }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Payment Options -->
                <div class="bg-white p-8 rounded-lg shadow-card border border-anthro-border">
                    <h2 class="text-[24px] font-medium tracking-tight text-anthro-ink mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-3 text-anthro-primary" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                            </path>
                        </svg>
                        Opsi Pembayaran
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach ($dp_options_list as $dpOpt)
                            <label
                                class="flex flex-col items-center justify-center p-5 border {{ $dp_option_id == $dpOpt->id ? 'border-anthro-primary bg-anthro-surface-1' : 'border-anthro-border bg-white' }} rounded-md cursor-pointer hover:bg-anthro-surface-1 transition-colors text-center h-full relative">
                                <input type="radio" wire:model.live="dp_option_id" value="{{ $dpOpt->id }}"
                                    class="sr-only">
                                @if ($dp_option_id == $dpOpt->id)
                                    <div class="absolute top-3 right-3 text-anthro-primary">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                @endif
                                <span class="font-medium text-anthro-ink mt-2">{{ $dpOpt->label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('dp_option_id')
                        <span class="text-anthro-primary text-sm mt-3 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Right Column: Summary -->
            <div class="lg:w-1/3">
                <div class="bg-white p-8 rounded-lg shadow-elevated border border-anthro-border sticky top-24">
                    <h2
                        class="text-[20px] font-medium text-anthro-ink mb-6 flex items-center justify-between border-b border-anthro-border pb-4">
                        Ringkasan Pesanan
                        <svg class="w-6 h-6 text-anthro-ink-muted" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                    </h2>

                    <div class="space-y-4 text-anthro-ink">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="block font-medium text-anthro-ink">{{ $package->name }}</span>
                                <span class="text-[15px] text-anthro-ink-muted">Paket Dasar</span>
                            </div>
                            <span class="font-medium">Rp {{ number_format($package->base_price, 0, ',', '.') }}</span>
                        </div>

                        @foreach ($selected_addons as $addonId => $isSelected)
                            @if ($isSelected)
                                @php $addon = $addons_list->firstWhere('id', $addonId); @endphp
                                @if ($addon)
                                    <div class="flex justify-between text-[15px]">
                                        <span class="text-anthro-ink-muted">+ {{ $addon->name }}</span>
                                        <span class="font-medium text-anthro-ink">Rp
                                            {{ number_format($addon->price, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                            @endif
                        @endforeach

                        <div class="border-t border-anthro-border pt-4 mt-6">
                            <div class="flex justify-between items-end mb-2">
                                <span class="font-medium text-anthro-ink">Total Biaya</span>
                                <span class="text-xl font-medium">Rp
                                    {{ number_format($total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="bg-anthro-surface-1 rounded-md p-5 mt-6 border border-anthro-border">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-medium text-anthro-ink">Tagihan Saat Ini</span>
                                <span class="text-2xl font-medium text-anthro-ink">Rp
                                    {{ number_format($dp_amount, 0, ',', '.') }}</span>
                            </div>
                            <p class="text-[14px] text-anthro-ink-muted leading-snug">*Pembayaran dijamin aman melalui
                                Midtrans</p>
                        </div>
                    </div>

                    @error('midtrans')
                        <div
                            class="mt-6 p-4 bg-[#FAF9F7] border border-anthro-primary text-anthro-primary rounded-md text-[15px] text-center">
                            {{ $message }}</div>
                    @enderror

                    <button wire:click="submit" wire:loading.attr="disabled"
                        class="mt-8 w-full flex justify-center items-center py-4 px-6 rounded-md text-white font-medium bg-anthro-primary hover:bg-anthro-primary-hover transition-colors duration-120 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-anthro-primary focus:ring-offset-anthro-canvas">
                        <span wire:loading.remove wire:target="submit">Bayar Sekarang</span>
                        <span wire:loading wire:target="submit" class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Memproses...
                        </span>
                    </button>

                    <div class="mt-6 flex justify-center gap-3 items-center opacity-60 grayscale">
                        <!-- Simulated Payment Gateway Badges -->
                        <div
                            class="text-[12px] font-medium text-anthro-ink-muted border border-anthro-border px-2 py-1 rounded-sm">
                            QRIS</div>
                        <div
                            class="text-[12px] font-medium text-anthro-ink-muted border border-anthro-border px-2 py-1 rounded-sm">
                            GOPAY</div>
                        <div
                            class="text-[12px] font-medium text-anthro-ink-muted border border-anthro-border px-2 py-1 rounded-sm">
                            BCA</div>
                        <div
                            class="text-[12px] font-medium text-anthro-ink-muted border border-anthro-border px-2 py-1 rounded-sm">
                            MANDIRI</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('open-snap', (event) => {
            if (typeof snap === 'undefined') {
                alert(
                    'Midtrans Snap tidak termuat. Mohon periksa koneksi internet Anda atau coba lagi nanti.');
                return;
            }

            snap.pay(event.token, {
                onSuccess: function(result) {
                    window.location.href = '/dashboard';
                },
                onPending: function(result) {
                    window.location.href = '/dashboard';
                },
                onError: function(result) {
                    alert("Pembayaran gagal! " + result.status_message);
                },
                onClose: function() {
                    // Optional: alert('Anda menutup pop-up tanpa menyelesaikan pembayaran');
                }
            });
        });
    });
</script>
