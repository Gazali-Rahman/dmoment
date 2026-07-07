<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-medium text-anthro-ink">Daftar Permission</h2>
        <button wire:click="create" class="bg-anthro-primary text-white px-4 py-2 rounded-md font-medium hover:bg-anthro-primary-hover transition-colors shadow-sm">
            + Tambah Permission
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
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Nama Permission</th>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Guard Name</th>
                    <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-anthro-border">
                @forelse($permissions as $permission)
                    <tr class="hover:bg-anthro-canvas/50 transition-colors">
                        <td class="px-6 py-4 font-medium text-anthro-ink">{{ $permission->name }}</td>
                        <td class="px-6 py-4 text-anthro-ink-muted text-sm">{{ $permission->guard_name }}</td>
                        <td class="px-6 py-4 text-right text-sm font-medium">
                            <button wire:click="edit({{ $permission->id }})" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                            <button wire:click="delete({{ $permission->id }})" class="text-red-600 hover:text-red-900">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-anthro-ink-muted">Belum ada data permission.</td>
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

            <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-anthro-border">
                    <h3 class="text-lg leading-6 font-medium text-anthro-ink" id="modal-title">
                        {{ $permissionId ? 'Edit Permission' : 'Tambah Permission Baru' }}
                    </h3>
                </div>
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-anthro-ink mb-1">Nama Permission</label>
                        <input type="text" wire:model="name" id="name" class="w-full rounded-md border-anthro-border shadow-sm focus:border-anthro-primary focus:ring focus:ring-anthro-primary focus:ring-opacity-50 text-anthro-ink" placeholder="contoh: view-reports">
                        @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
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
