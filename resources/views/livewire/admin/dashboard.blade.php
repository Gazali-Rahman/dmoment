<div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-card border border-anthro-border p-6 flex flex-col justify-center">
            <h3 class="text-anthro-ink-muted text-sm font-semibold uppercase tracking-wider mb-2">Total Pemesanan</h3>
            <p class="text-4xl font-medium tracking-tight text-anthro-ink">{{ $stats['total_bookings'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-card border border-anthro-border p-6 flex flex-col justify-center">
            <h3 class="text-anthro-ink-muted text-sm font-semibold uppercase tracking-wider mb-2">Pemesanan Tertunda</h3>
            <p class="text-4xl font-medium tracking-tight text-anthro-primary">{{ $stats['pending_bookings'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-card border border-anthro-border p-6 flex flex-col justify-center">
            <h3 class="text-anthro-ink-muted text-sm font-semibold uppercase tracking-wider mb-2">Total Paket</h3>
            <p class="text-4xl font-medium tracking-tight text-anthro-ink">{{ $stats['total_packages'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-card border border-anthro-border p-6 flex flex-col justify-center">
            <h3 class="text-anthro-ink-muted text-sm font-semibold uppercase tracking-wider mb-2">Total Pengguna</h3>
            <p class="text-4xl font-medium tracking-tight text-anthro-ink">{{ $stats['total_users'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-card border border-anthro-border overflow-hidden">
        <div class="px-6 py-4 border-b border-anthro-border bg-anthro-surface-1 flex justify-between items-center">
            <h3 class="font-medium text-anthro-ink text-[17px]">Pemesanan Terbaru</h3>
            <a href="{{ route('admin.reports.booking') }}" class="text-anthro-primary text-sm font-medium hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-anthro-border">
                <thead class="bg-white">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Klien</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Tanggal Acara</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Total Harga</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-anthro-border">
                    @forelse($recent_bookings as $booking)
                        <tr class="hover:bg-anthro-canvas/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-anthro-ink">{{ $booking->user->name ?? 'Guest' }}</div>
                                <div class="text-xs text-anthro-ink-muted">{{ $booking->packages->first()->name ?? 'Custom' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-anthro-ink">
                                {{ $booking->event_date->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-anthro-ink">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-md 
                                    {{ $booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-anthro-ink-muted text-sm">
                                Belum ada data pemesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
