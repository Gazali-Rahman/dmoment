<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $booking->id }} - DMoment</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            body { background-color: white !important; }
            .no-print { display: none !important; }
            .print-border { border: 1px solid #e5e7eb !important; }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans text-gray-800 antialiased py-8">
    
    <div class="max-w-3xl mx-auto bg-white p-8 md:p-12 shadow-sm rounded-lg print-border" id="invoice-container">
        
        <!-- Header -->
        <div class="flex justify-between items-start mb-8 border-b border-gray-200 pb-8">
            <div>
                <h1 class="text-4xl font-bold text-anthro-primary tracking-tight">INVOICE</h1>
                <p class="text-gray-500 mt-1">#INV-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                <div class="mt-4">
                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                        {{ $booking->remaining_debt <= 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $booking->remaining_debt <= 0 ? 'LUNAS (PAID)' : 'BELUM LUNAS (UNPAID)' }}
                    </span>
                </div>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-bold text-gray-800">D'Moment Photography</h2>
                <p class="text-gray-500 text-sm mt-1">Jl. Contoh Studio No. 123<br>Jakarta, Indonesia<br>hello@dmoment.co</p>
            </div>
        </div>

        <!-- Billing Info -->
        <div class="flex justify-between mb-8">
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Ditagihkan Kepada:</h3>
                <p class="font-medium text-gray-800 text-lg">{{ $booking->user->name ?? 'Guest' }}</p>
                <p class="text-gray-500">{{ $booking->user->email ?? '-' }}</p>
                <p class="text-gray-500">{{ $booking->user->phone ?? '-' }}</p>
            </div>
            <div class="text-right">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Detail Acara:</h3>
                <p class="font-medium text-gray-800">Tanggal Acara: {{ $booking->event_date->format('d F Y') }}</p>
                <p class="text-gray-500">Waktu: {{ $booking->event_time ?? '-' }}</p>
                <p class="text-gray-500">Lokasi: {{ $booking->location ?? '-' }}</p>
            </div>
        </div>

        <!-- Items Table -->
        <div class="mb-8 overflow-hidden rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi Layanan</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah (Rp)</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <!-- Packages -->
                    @foreach($booking->packages as $package)
                    <tr>
                        <td class="px-6 py-4 whitespace-normal">
                            <div class="font-medium text-gray-800">Paket: {{ $package->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right font-medium text-gray-800">
                            {{ number_format($package->pivot->price ?? $package->base_price, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach

                    <!-- Add-ons -->
                    @foreach($booking->addons as $addon)
                    <tr>
                        <td class="px-6 py-4 whitespace-normal">
                            <div class="text-gray-600">Add-on: {{ $addon->name }} (x{{ $addon->pivot->qty ?? 1 }})</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-gray-600">
                            {{ number_format($addon->pivot->subtotal ?? ($addon->price * ($addon->pivot->qty ?? 1)), 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Summary -->
        <div class="flex justify-end">
            <div class="w-full sm:w-1/2 md:w-1/3">
                
                @php
                    // Calculate Subtotal manually just for display if needed, but total_price is already in booking
                    $subtotal = 0;
                    foreach($booking->packages as $p) $subtotal += $p->pivot->price ?? $p->base_price;
                    foreach($booking->addons as $a) $subtotal += $a->pivot->subtotal ?? ($a->price * ($a->pivot->qty ?? 1));
                    
                    $discount = 0;
                    $promoCode = '';
                    if($booking->bookingPromos && $booking->bookingPromos->isNotEmpty()) {
                        $promoMap = $booking->bookingPromos->first()->promo;
                        if ($promoMap) {
                            $promoCode = $promoMap->code;
                            if($promoMap->discount_type == 'percentage') {
                                $discount = ($subtotal * $promoMap->discount_amount) / 100;
                            } else {
                                $discount = $promoMap->discount_amount;
                            }
                        }
                    }
                @endphp

                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-medium">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                
                @if($discount > 0)
                <div class="flex justify-between py-2 border-b border-gray-100 text-green-600">
                    <span>Diskon ({{ $promoCode }})</span>
                    <span>- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                </div>
                @endif
                
                <div class="flex justify-between py-3 border-b-2 border-gray-800">
                    <span class="font-bold text-gray-800">Total Harga</span>
                    <span class="font-bold text-gray-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
                
                <div class="flex justify-between py-2 border-b border-gray-100 text-blue-600">
                    <span>Telah Dibayar (DP/Lunas)</span>
                    <span>- Rp {{ number_format($booking->total_paid, 0, ',', '.') }}</span>
                </div>
                
                <div class="flex justify-between py-3 mt-1 bg-gray-50 px-2 rounded font-bold {{ $booking->remaining_debt > 0 ? 'text-red-600' : 'text-green-600' }}">
                    <span>SISA TAGIHAN</span>
                    <span>Rp {{ number_format($booking->remaining_debt, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-16 pt-8 border-t border-gray-200 text-sm text-gray-500 text-center">
            <p>Terima kasih atas kepercayaan Anda menggunakan layanan DMoment Photography.</p>
            <p class="mt-1">Pembayaran dapat ditransfer ke BCA 1234567890 a.n DMoment Studio.</p>
        </div>
    </div>

    <!-- Actions (No Print) -->
    <div class="max-w-3xl mx-auto mt-6 flex justify-end space-x-4 no-print">
        <button onclick="window.close()" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 font-medium hover:bg-gray-50 transition-colors">
            Tutup
        </button>
        <button onclick="window.print()" class="px-6 py-2 bg-anthro-primary text-white rounded-md font-medium hover:bg-anthro-primary-hover transition-colors shadow-sm flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Invoice
        </button>
    </div>

    <script>
        // Auto print if URL has ?print=true
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            if(urlParams.has('print') && urlParams.get('print') === 'true') {
                setTimeout(function() {
                    window.print();
                }, 500);
            }
        };
    </script>
</body>
</html>
