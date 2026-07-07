<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-medium text-anthro-ink">Pengaturan Web</h2>
    </div>

    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-50 text-green-800 rounded-md border border-green-200">
            {{ session('message') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-card border border-anthro-border overflow-hidden">
        <div class="px-6 py-5 border-b border-anthro-border bg-anthro-surface-1">
            <h3 class="text-lg font-medium leading-6 text-anthro-ink">Pengaturan Sistem</h3>
            <p class="mt-1 text-sm text-anthro-ink-muted">Ubah berbagai preferensi dan nilai dasar aplikasi di sini.</p>
        </div>
        
        <div class="px-6 py-6">
            <form wire:submit="save">
                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    
                    <div class="sm:col-span-3">
                        <label for="max_bookings_per_day" class="block text-sm font-medium text-anthro-ink mb-1">
                            Batas Maksimal Booking per Hari
                        </label>
                        <div class="mt-1">
                            <input type="number" wire:model="max_bookings_per_day" id="max_bookings_per_day" class="shadow-sm focus:ring-anthro-primary focus:border-anthro-primary block w-full sm:text-sm border-gray-300 rounded-md text-anthro-ink bg-anthro-canvas/50" min="1">
                        </div>
                        <p class="mt-2 text-xs text-anthro-ink-muted">Berapa banyak jumlah antrian/pesanan yang bisa diterima pada tanggal yang persis sama.</p>
                        @error('max_bookings_per_day') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                </div>

                <div class="mt-8 pt-5 border-t border-anthro-border flex justify-end">
                    <button type="submit" class="bg-anthro-primary text-white px-4 py-2 rounded-md font-medium hover:bg-anthro-primary-hover transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-anthro-primary">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
