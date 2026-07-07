    <nav class="bg-anthro-canvas/90 backdrop-blur-md sticky top-0 z-50 border-b border-anthro-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-[32px] font-abigail tracking-tight text-anthro-ink">Dmoment.</a>
                </div>
                <div class="flex items-center gap-6">
                    @auth
                        <div class="flex items-center gap-4">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 hover:opacity-80 transition-opacity">
                                <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&color=453d38&background=f4f0ec' }}" referrerpolicy="no-referrer" alt="Profile" class="w-10 h-10 rounded-full border border-anthro-border object-cover">
                                <div class="hidden md:block">
                                    <p class="text-anthro-ink font-medium text-[15px] leading-tight">{{ auth()->user()->name }}</p>
                                    <p class="text-anthro-ink-muted text-[13px]">Client Area</p>
                                </div>
                            </a>
                            <button wire:click="logout" title="Keluar" class="ml-2 text-anthro-ink-muted hover:text-red-600 transition-colors p-2 rounded-full hover:bg-anthro-surface-1 focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-anthro-ink hover:text-anthro-primary font-medium transition-colors text-[15px]">Masuk</a>
                        <a href="{{ route('login') }}" class="bg-anthro-ink text-white px-5 py-2.5 rounded text-[15px] font-medium hover:bg-anthro-ink/90 transition-colors">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
