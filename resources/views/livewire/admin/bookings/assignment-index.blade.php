<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-medium text-anthro-ink">Daftar Penugasan Tim</h2>
            <p class="text-sm text-anthro-ink-muted mt-1">Kelola staf yang bertugas untuk setiap pemesanan (Booking).</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-card border border-anthro-border overflow-hidden mb-8 p-4">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" wire:model.live="search" placeholder="Cari nama klien..." class="w-full rounded-md border-anthro-border bg-anthro-canvas/50 shadow-sm focus:border-anthro-primary focus:ring focus:ring-anthro-primary focus:ring-opacity-50 text-anthro-ink text-[15px]">
            </div>
            <div class="w-full md:w-64">
                <select wire:model.live="status" class="w-full rounded-md border-anthro-border bg-anthro-canvas/50 shadow-sm focus:border-anthro-primary focus:ring focus:ring-anthro-primary focus:ring-opacity-50 text-anthro-ink text-[15px]">
                    <option value="">Semua Status</option>
                    <option value="dp_paid">DP Terbayar (Siap Eksekusi)</option>
                    <option value="completed">Lunas (Selesai)</option>
                    <option value="cancelled">Dibatalkan</option>
                </select>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-card border border-anthro-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-anthro-ink-muted uppercase tracking-wider">Tanggal Acara</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-anthro-ink-muted uppercase tracking-wider">Klien / Pesanan</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-anthro-ink-muted uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-anthro-ink-muted uppercase tracking-wider">Jumlah Staf (Tim)</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-anthro-ink-muted uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($bookings as $booking)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $booking->event_date->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $booking->client_name ?? $booking->user->name }}</div>
                                <div class="text-sm text-gray-500">
                                    @foreach($booking->packages as $p)
                                        {{ $p->name }}@if(!$loop->last), @endif
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($booking->status == 'pending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                                @elseif($booking->status == 'dp_paid')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">DP Terbayar</span>
                                @elseif($booking->status == 'completed')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Lunas</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Batal</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-anthro-ink">
                                {{ $booking->bookingHandlers->count() }} Orang
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('admin.bookings.handle', $booking->id) }}" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-anthro-primary hover:bg-anthro-primary-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-anthro-primary">
                                    <svg class="mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    Kelola Tim
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
                                Tidak ada data pemesanan yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bookings->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>
