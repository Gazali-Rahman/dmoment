<div class="min-h-screen bg-anthro-canvas text-anthro-ink">
    <!-- Navbar -->
    @include('components.navbar')

    <!-- Hero Section -->
    <div class="relative bg-anthro-canvas">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32 relative z-10 text-center">
            <h1 class="text-[52px] leading-[1.08] tracking-[-0.03em] font-medium text-anthro-ink mb-6">
                Abadikan Momen Terbaik Anda
            </h1>
            <p class="mt-4 max-w-[960px] mx-auto text-lg text-anthro-ink-muted mb-12">
                Layanan fotografi profesional untuk setiap momen berharga. Dari pre-wedding hingga acara keluarga, kami
                siap membekukannya dalam frame yang tak terlupakan.
            </p>
            <div class="flex justify-center gap-4">
                <a href="#packages"
                    class="bg-anthro-primary text-white px-6 py-3 rounded-md font-medium text-[17px] hover:bg-anthro-primary-hover transition-colors">
                    Lihat Paket Kami
                </a>
            </div>
        </div>
    </div>

    <!-- Packages Section -->
    <div id="packages" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 border-t border-anthro-border">
        <div class="text-center mb-16">
            <h2 class="text-[40px] leading-tight font-medium tracking-tight text-anthro-ink">Pilihan Paket Fotografi
            </h2>
            <p class="mt-4 text-lg text-anthro-ink-muted">Pilih paket yang paling sesuai dengan kebutuhan acara Anda.
            </p>
        </div>

        @if (session('status'))
            <div
                class="mb-8 p-4 bg-anthro-surface-1 text-anthro-ink rounded-md max-w-3xl mx-auto text-center font-medium border border-anthro-border">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($packages as $package)
                <div
                    class="bg-white rounded-lg shadow-card border border-anthro-border overflow-hidden flex flex-col group hover:shadow-elevated transition-shadow duration-240">
                    <div class="p-8 flex-grow">
                        <h3
                            class="text-[24px] font-medium text-anthro-ink mb-3 group-hover:text-anthro-primary transition-colors">
                            {{ $package->name }}</h3>
                        <p class="text-[17px] text-anthro-ink-muted mb-8 leading-[1.65]">{{ $package->description }}</p>
                        <div class="flex items-baseline">
                            <span class="text-[32px] font-medium text-anthro-ink tracking-tight">Rp
                                {{ number_format($package->base_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="p-8 pt-0 mt-auto bg-white">
                        <button wire:click="bookPackage({{ $package->id }})"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md text-[17px] font-medium text-white bg-anthro-primary hover:bg-anthro-primary-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-anthro-primary transition-colors focus:ring-offset-white">
                            Pesan Sekarang
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-anthro-ink-muted text-[17px]">
                    Belum ada paket yang tersedia.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-anthro-surface-1 border-t border-anthro-border mt-10">
        <div class="max-w-[1200px] mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-anthro-ink-muted text-[15px] font-medium">
                &copy; {{ date('Y') }} Dmoment Photography. All rights reserved.
            </p>
        </div>
    </footer>
</div>
