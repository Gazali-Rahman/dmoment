<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-medium text-anthro-ink">Daftar Paket</h2>
        <button wire:click="create" class="bg-anthro-primary text-white px-4 py-2 rounded-md font-medium hover:bg-anthro-primary-hover transition-colors shadow-sm">
            + Tambah Paket
        </button>
    </div>

    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-50 text-green-800 rounded-md border border-green-200">
            {{ session('message') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-card border border-anthro-border overflow-hidden">
        <table class="min-w-full divide-y divide-anthro-border">
            <thead class="bg-anthro-surface-1">
                <tr>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Nama Paket</th>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Deskripsi Singkat</th>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Harga Dasar</th>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-anthro-border">
                @forelse($packages as $package)
                    <tr class="hover:bg-anthro-canvas/50 transition-colors">
                        <td class="px-6 py-4 font-medium text-anthro-ink">{{ $package->name }}</td>
                        <td class="px-6 py-4 text-anthro-ink-muted text-sm truncate max-w-xs">{{ $package->description }}</td>
                        <td class="px-6 py-4 text-anthro-ink">Rp {{ number_format($package->base_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-md 
                                {{ $package->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-medium">
                            <button wire:click="edit({{ $package->id }})" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-anthro-ink-muted">Belum ada data paket.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal Form -->
    @if($isModalOpen)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-900/30 backdrop-blur-sm transition-opacity" aria-hidden="true" wire:click="$set('isModalOpen', false)"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-anthro-border">
                    <h3 class="text-lg leading-6 font-medium text-anthro-ink" id="modal-title">
                        {{ $packageId ? 'Edit Paket' : 'Tambah Paket Baru' }}
                    </h3>
                </div>
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 max-h-[60vh] overflow-y-auto">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-anthro-ink mb-1">Nama Paket</label>
                            <input type="text" wire:model="name" id="name" class="w-full rounded-md border-anthro-border shadow-sm focus:border-anthro-primary focus:ring focus:ring-anthro-primary focus:ring-opacity-50 text-anthro-ink">
                            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="base_price" class="block text-sm font-medium text-anthro-ink mb-1">Harga Dasar (Rp)</label>
                            <input type="number" wire:model="base_price" id="base_price" class="w-full rounded-md border-anthro-border shadow-sm focus:border-anthro-primary focus:ring focus:ring-anthro-primary focus:ring-opacity-50 text-anthro-ink">
                            @error('base_price') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="edited_photo_limit" class="block text-sm font-medium text-anthro-ink mb-1">Batas Foto Edit (Maksimal)</label>
                            <input type="number" wire:model="edited_photo_limit" id="edited_photo_limit" class="w-full rounded-md border-anthro-border shadow-sm focus:border-anthro-primary focus:ring focus:ring-anthro-primary focus:ring-opacity-50 text-anthro-ink">
                            <p class="text-xs text-gray-400 mt-1">Jumlah foto yang bisa dipilih klien untuk diedit.</p>
                            @error('edited_photo_limit') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-anthro-ink mb-1">Deskripsi Paket</label>
                        <textarea wire:model="description" id="description" rows="3" class="w-full rounded-md border-anthro-border shadow-sm focus:border-anthro-primary focus:ring focus:ring-anthro-primary focus:ring-opacity-50 text-anthro-ink"></textarea>
                        @error('description') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" wire:model="is_active" class="rounded border-gray-300 text-anthro-primary shadow-sm focus:border-anthro-primary focus:ring focus:ring-anthro-primary focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-anthro-ink">Paket Aktif (Bisa dibeli)</span>
                        </label>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-anthro-border">
                    <button wire:click="save" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-anthro-primary text-base font-medium text-white hover:bg-anthro-primary-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-anthro-primary sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Simpan
                    </button>
                    <button wire:click="$set('isModalOpen', false)" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
