<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-medium text-anthro-ink">Daftar Pengguna (User Operational)</h2>
        <button wire:click="create" class="bg-anthro-primary text-white px-4 py-2 rounded-md font-medium hover:bg-anthro-primary-hover transition-colors shadow-sm">
            + Tambah User
        </button>
    </div>

    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-50 text-green-800 rounded-md border border-green-200">
            {{ session('message') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-4 p-4 bg-red-50 text-red-800 rounded-md border border-red-200">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-card border border-anthro-border overflow-hidden">
        <table class="min-w-full divide-y divide-anthro-border">
            <thead class="bg-anthro-surface-1">
                <tr>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Nama & Email</th>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Role</th>
                    <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-anthro-ink-muted uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-anthro-border">
                @forelse($users as $user)
                    <tr class="hover:bg-anthro-canvas/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-anthro-ink">{{ $user->name }}</div>
                            <div class="text-xs text-anthro-ink-muted">{{ $user->email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @forelse($user->roles as $role)
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-md bg-blue-100 text-blue-800 mr-1 mb-1">
                                    {{ $role->name }}
                                </span>
                            @empty
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-md bg-gray-100 text-gray-800">
                                    Belum ada role
                                </span>
                            @endforelse
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-medium">
                            <button wire:click="edit({{ $user->id }})" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                            @if(!$user->hasRole('Super Admin'))
                                <button wire:click="delete({{ $user->id }})" class="text-red-600 hover:text-red-900">Hapus</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-anthro-ink-muted">Belum ada data user.</td>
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
                        {{ $userId ? 'Edit User' : 'Tambah User Baru' }}
                    </h3>
                </div>
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 max-h-[60vh] overflow-y-auto">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-anthro-ink mb-1">Nama Lengkap</label>
                            <input type="text" wire:model="name" id="name" class="w-full rounded-md border-anthro-border shadow-sm focus:border-anthro-primary focus:ring focus:ring-anthro-primary focus:ring-opacity-50 text-anthro-ink">
                            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-anthro-ink mb-1">Email</label>
                            <input type="email" wire:model="email" id="email" class="w-full rounded-md border-anthro-border shadow-sm focus:border-anthro-primary focus:ring focus:ring-anthro-primary focus:ring-opacity-50 text-anthro-ink">
                            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="password" class="block text-sm font-medium text-anthro-ink mb-1">
                            Password 
                            @if($userId) <span class="text-xs text-gray-400 font-normal">(Kosongkan jika tidak ingin diubah)</span> @endif
                        </label>
                        <input type="password" wire:model="password" id="password" class="w-full rounded-md border-anthro-border shadow-sm focus:border-anthro-primary focus:ring focus:ring-anthro-primary focus:ring-opacity-50 text-anthro-ink">
                        @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-anthro-ink mb-3 border-b border-anthro-border pb-2">Pilih Role Pengguna</label>
                        
                        @if($allRoles->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($allRoles as $role)
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" wire:model="selectedRoles" value="{{ $role->name }}" class="rounded border-gray-300 text-anthro-primary shadow-sm focus:border-anthro-primary focus:ring focus:ring-anthro-primary focus:ring-opacity-50">
                                        <span class="ml-2 text-sm text-anthro-ink">{{ $role->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-anthro-ink-muted italic">Belum ada role yang terdaftar. Buat role terlebih dahulu.</p>
                        @endif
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
