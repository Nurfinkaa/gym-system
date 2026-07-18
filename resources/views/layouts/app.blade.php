<!DOCTYPE html>
<html lang="id" x-data="{ sidebarOpen: false }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Gym Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <div class="flex min-h-screen">

        {{-- Overlay mobile --}}
        <div x-show="sidebarOpen" x-cloak
             class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"
             @click="sidebarOpen = false"></div>

        {{-- SIDEBAR --}}
        <aside
            class="fixed z-40 inset-y-0 left-0 w-64 transform bg-gradient-to-b from-blue-700 via-blue-600 to-blue-700
                   text-white transition-transform duration-200 ease-in-out
                   lg:translate-x-0 lg:static lg:inset-auto"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            <div class="flex items-center gap-2 px-6 h-16 border-b border-white/10">
                <div class="grid h-9 w-9 place-items-center rounded-xl bg-white/15 font-bold">GM</div>
                <span class="text-lg font-semibold tracking-wide">Gym Manager</span>
            </div>

            <nav class="mt-4 flex flex-col gap-1 px-3">
                @php
                    $menu = [
                        ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'home'],
                        ['label' => 'Member', 'route' => 'member.index', 'icon' => 'users'],
                        ['label' => 'Pengunjung', 'route' => 'pengunjung.index', 'icon' => 'user-check'],
                        ['label' => 'Transaksi', 'route' => 'transaksi.index', 'icon' => 'credit-card'],
                        ['label' => 'Kelas', 'route' => 'kelas.index', 'icon' => 'dumbbell'],
                        ['label' => 'Stok Barang', 'route' => 'stok.index', 'icon' => 'package'],
                        ['label' => 'Laporan', 'route' => 'laporan.index', 'icon' => 'bar-chart-2'],
                        ['label' => 'Pengaturan', 'route' => 'pengaturan.index', 'icon' => 'settings'],
                    ];
                @endphp

                @foreach ($menu as $item)
                    @php $active = Route::is($item['route']) || Route::is(str($item['route'])->before('.').'.*'); @endphp
                    <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                              {{ $active ? 'bg-white text-blue-700 shadow-sm' : 'text-blue-50 hover:bg-white/10' }}">
                        <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4"></i>
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}" class="mt-4 border-t border-white/10 pt-4">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-blue-50 hover:bg-white/10">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        {{-- MAIN --}}
        <div class="flex min-h-screen flex-1 flex-col lg:pl-0">

            {{-- NAVBAR --}}
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm lg:px-6">
                <div class="flex items-center gap-3">
                    <button class="lg:hidden" @click="sidebarOpen = true">
                        <i data-lucide="menu" class="h-6 w-6 text-slate-500"></i>
                    </button>
                    <div>
                        <h1 class="text-sm font-semibold text-slate-800">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-xs text-slate-400">@yield('breadcrumb', 'Dashboard')</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="relative hidden md:block">
                        <i data-lucide="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400"></i>
                        <input type="text" placeholder="Cari..."
                               class="w-64 rounded-lg border border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-sm
                                      focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>

                    <button class="relative rounded-full p-2 hover:bg-slate-100">
                        <i data-lucide="bell" class="h-5 w-5 text-slate-500"></i>
                        <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-red-500"></span>
                    </button>

                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=2563EB&color=fff"
                                 class="h-9 w-9 rounded-full" alt="Admin">
                            <span class="hidden text-sm font-medium md:block">{{ auth()->user()->name ?? 'Admin' }}</span>
                            <i data-lucide="chevron-down" class="hidden h-4 w-4 text-slate-400 md:block"></i>
                        </button>
                        <div x-show="open" x-cloak @click.outside="open = false"
                             class="absolute right-0 mt-2 w-44 rounded-xl border border-slate-100 bg-white py-1 shadow-lg">
                            <a href="#" class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Profil</a>
                            <a href="{{ Route::has('pengaturan.index') ? route('pengaturan.index') : '#' }}"
                               class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Pengaturan</a>
                            <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
                                @csrf
                                <button class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- CONTENT --}}
            <main class="flex-1 p-4 lg:p-6">
                @if (session('success'))
                    <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
    @stack('scripts')
</body>
</html>
