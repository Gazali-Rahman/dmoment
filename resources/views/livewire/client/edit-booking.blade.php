<div class="min-h-screen bg-anthro-canvas py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <a href="{{ route('dashboard') }}"
                class="text-anthro-primary hover:text-anthro-primary-hover flex items-center font-medium transition-colors">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali ke Dashboard
            </a>
            <h1 class="text-[40px] leading-tight font-medium tracking-tight text-anthro-ink mt-6">Ubah Rincian Pesanan
            </h1>
            <p class="text-anthro-ink-muted mt-2 text-lg">Ubah detail pemesanan #BKG-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}.</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Left Column: Form -->
            <div class="lg:w-2/3 space-y-12">
                <!-- Package Selection -->
                <div class="bg-white p-8 rounded-lg shadow-card border border-anthro-border">
                    <h2 class="text-[24px] font-medium tracking-tight text-anthro-ink mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-3 text-anthro-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        Pilih Paket Utama
                    </h2>
                    <select wire:model.live="package_id" class="w-full px-4 py-3 rounded-md border border-anthro-border focus:ring-1 focus:ring-anthro-primary focus:border-anthro-primary outline-none transition-colors text-anthro-ink bg-anthro-canvas focus:bg-white">
                        @foreach($packages_list as $pkg)
                            <option value="{{ $pkg->id }}">{{ $pkg->name }} - Rp {{ number_format($pkg->base_price, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                    @error('package_id') <span class="text-anthro-primary text-sm mt-2 block">{{ $message }}</span> @enderror
                </div>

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
                                defaultDate: '{{ $event_date }}',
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
            </div>

            <!-- Right Column: Summary -->
            <div class="lg:w-1/3">
                <div class="bg-white p-8 rounded-lg shadow-elevated border border-anthro-border sticky top-24">
                    <h2
                        class="text-[20px] font-medium text-anthro-ink mb-6 flex items-center justify-between border-b border-anthro-border pb-4">
                        Ringkasan Perubahan
                        <svg class="w-6 h-6 text-anthro-ink-muted" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                    </h2>

                    <div class="space-y-4 text-anthro-ink">
                        @php 
                            $selectedPackage = $packages_list->firstWhere('id', $package_id);
                        @endphp
                        @if($selectedPackage)
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="block font-medium text-anthro-ink">{{ $selectedPackage->name }}</span>
                                    <span class="text-[15px] text-anthro-ink-muted">Paket Utama</span>
                                </div>
                                <span class="font-medium">Rp {{ number_format($selectedPackage->base_price, 0, ',', '.') }}</span>
                            </div>
                        @endif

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
                                <span class="font-medium text-anthro-ink">Total Biaya Baru</span>
                                <span class="text-xl font-medium">Rp
                                    {{ number_format($total_price, 0, ',', '.') }}</span>
                            </div>
                            
                            @if($booking->status == 'dp_paid')
                            <div class="flex justify-between items-end mb-2 text-emerald-600">
                                <span class="font-medium text-sm">Sudah Dibayar (DP)</span>
                                <span class="font-medium text-sm">- Rp
                                    {{ number_format($paid_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-end mb-2 border-t border-slate-100 pt-2 text-slate-800">
                                <span class="font-bold text-sm">Sisa Pelunasan Baru</span>
                                <span class="font-bold text-sm text-red-600">Rp
                                    {{ number_format(max(0, $total_price - $paid_amount), 0, ',', '.') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    @error('package_id')
                        <div class="mt-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-md text-[13px]">
                            {{ $message }}
                        </div>
                    @enderror

                    <button wire:click="submit" wire:loading.attr="disabled"
                        class="mt-8 w-full flex justify-center items-center py-4 px-6 rounded-md text-white font-medium bg-anthro-primary hover:bg-anthro-primary-hover transition-colors duration-120 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-anthro-primary focus:ring-offset-anthro-canvas">
                        <span wire:loading.remove wire:target="submit">Simpan Perubahan</span>
                        <span wire:loading wire:target="submit" class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
