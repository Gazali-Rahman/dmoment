<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-paperlogy antialiased bg-anthro-canvas text-anthro-ink text-[15px] leading-[1.65]">
    <div class="flex min-h-screen">
        
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-anthro-border hidden md:flex flex-col">
            <div class="h-16 flex items-center px-6 border-b border-anthro-border">
                <a href="{{ route('admin.dashboard') ?? '#' }}" class="text-xl font-bold tracking-tight text-anthro-ink flex items-center">
                    <span class="text-anthro-primary mr-1">Dmoment</span> Admin
                </a>
            </div>
            
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                <div class="text-[13px] font-semibold text-anthro-ink-muted uppercase tracking-wider mb-2 mt-4 px-2">Laporan</div>
                <a href="{{ route('admin.reports.booking') ?? '#' }}" class="flex items-center px-2 py-2 rounded-md {{ request()->routeIs('admin.reports.booking') ? 'bg-anthro-surface-1 text-anthro-primary font-medium' : 'text-anthro-ink hover:bg-anthro-surface-1 transition-colors' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Laporan Booking
                </a>
                <a href="{{ route('admin.reports.receivable') ?? '#' }}" class="flex items-center px-2 py-2 rounded-md {{ request()->routeIs('admin.reports.receivable') ? 'bg-anthro-surface-1 text-anthro-primary font-medium' : 'text-anthro-ink hover:bg-anthro-surface-1 transition-colors' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Laporan Piutang
                </a>

                <div class="text-[13px] font-semibold text-anthro-ink-muted uppercase tracking-wider mb-2 mt-6 px-2">Operasional</div>
                <a href="{{ route('admin.bookings.assignments') ?? '#' }}" class="flex items-center px-2 py-2 rounded-md {{ request()->routeIs('admin.bookings.assignments') ? 'bg-anthro-surface-1 text-anthro-primary font-medium' : 'text-anthro-ink hover:bg-anthro-surface-1 transition-colors' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Penugasan Tim
                </a>

                <div class="text-[13px] font-semibold text-anthro-ink-muted uppercase tracking-wider mb-2 mt-6 px-2">Master Data</div>
                <a href="{{ route('admin.packages.index') ?? '#' }}" class="flex items-center px-2 py-2 rounded-md {{ request()->routeIs('admin.packages.*') ? 'bg-anthro-surface-1 text-anthro-primary font-medium' : 'text-anthro-ink hover:bg-anthro-surface-1 transition-colors' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Packages
                </a>
                <a href="{{ route('admin.addons.index') ?? '#' }}" class="flex items-center px-2 py-2 rounded-md {{ request()->routeIs('admin.addons.*') ? 'bg-anthro-surface-1 text-anthro-primary font-medium' : 'text-anthro-ink hover:bg-anthro-surface-1 transition-colors' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Add-Ons
                </a>
                <a href="{{ route('admin.promos.index') ?? '#' }}" class="flex items-center px-2 py-2 rounded-md {{ request()->routeIs('admin.promos.*') ? 'bg-anthro-surface-1 text-anthro-primary font-medium' : 'text-anthro-ink hover:bg-anthro-surface-1 transition-colors' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    Promos
                </a>

                <div class="text-[13px] font-semibold text-anthro-ink-muted uppercase tracking-wider mb-2 mt-6 px-2">Users & Roles</div>
                <a href="{{ route('admin.users.index') ?? '#' }}" class="flex items-center px-2 py-2 rounded-md {{ request()->routeIs('admin.users.*') ? 'bg-anthro-surface-1 text-anthro-primary font-medium' : 'text-anthro-ink hover:bg-anthro-surface-1 transition-colors' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    User Operational
                </a>
                <a href="{{ route('admin.roles.index') ?? '#' }}" class="flex items-center px-2 py-2 rounded-md {{ request()->routeIs('admin.roles.*') ? 'bg-anthro-surface-1 text-anthro-primary font-medium' : 'text-anthro-ink hover:bg-anthro-surface-1 transition-colors' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    Role Management
                </a>
                <a href="{{ route('admin.permissions.index') ?? '#' }}" class="flex items-center px-2 py-2 rounded-md {{ request()->routeIs('admin.permissions.*') ? 'bg-anthro-surface-1 text-anthro-primary font-medium' : 'text-anthro-ink hover:bg-anthro-surface-1 transition-colors' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                    Permissions
                </a>

                <div class="text-[13px] font-semibold text-anthro-ink-muted uppercase tracking-wider mb-2 mt-6 px-2">Sistem</div>
                <a href="{{ route('admin.settings.index') ?? '#' }}" class="flex items-center px-2 py-2 rounded-md {{ request()->routeIs('admin.settings.*') ? 'bg-anthro-surface-1 text-anthro-primary font-medium' : 'text-anthro-ink hover:bg-anthro-surface-1 transition-colors' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Pengaturan Web
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Header -->
            <header class="h-16 bg-white border-b border-anthro-border flex items-center justify-between px-6 z-10">
                <div class="flex items-center">
                    <button class="md:hidden text-anthro-ink-muted hover:text-anthro-ink focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <h2 class="text-xl font-medium text-anthro-ink ml-4 md:ml-0">{{ $title ?? 'Admin Dashboard' }}</h2>
                </div>
                <div class="flex items-center">
                    <span class="text-sm font-medium text-anthro-ink mr-4">{{ auth()->user()->name ?? 'Admin User' }}</span>
                    <form method="POST" action="{{ route('logout') ?? '#' }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-anthro-primary hover:text-anthro-primary-hover">Logout</button>
                    </form>
                </div>
            </header>

            <!-- Page Content -->
            <div class="flex-1 overflow-auto p-6 md:p-8">
                {{ $slot }}
            </div>
        </main>
    </div>

    @livewireScripts
</body>
</html>
