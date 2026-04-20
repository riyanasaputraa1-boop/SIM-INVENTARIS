<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Professional Dark Theme + Sidebar Styles -->
        <style>
            /* ===== DARK THEME CORE ===== */
            :root {
                --sidebar-width: 260px;
                --sidebar-bg: #0f172a;
                --sidebar-border: #1e293b;
                --sidebar-text: #94a3b8;
                --sidebar-text-hover: #f1f5f9;
                --sidebar-active-bg: rgba(99, 102, 241, 0.15);
                --sidebar-active-text: #818cf8;
                --sidebar-active-border: #6366f1;
                --topbar-height: 64px;
            }

            /* Backgrounds */
            .bg-gray-100 { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important; }
            .bg-white { background-color: #1e293b !important; border-color: #334155 !important; }
            .bg-gray-50 { background-color: #0f172a !important; }

            /* Typography (High Contrast) */
            .text-gray-900, .text-gray-800 { color: #ffffff !important; }
            .text-gray-700 { color: #f1f5f9 !important; }
            .text-gray-500 { color: #cbd5e1 !important; }

            /* Borders */
            .border-gray-100, .border-gray-200, .border-gray-300 { border-color: #334155 !important; }

            /* Inputs */
            input, select, textarea {
                background-color: #0f172a !important;
                color: #ffffff !important;
                border: 1px solid #334155 !important;
            }
            input:focus, select:focus, textarea:focus {
                border-color: #6366f1 !important;
                box-shadow: 0 0 0 1px #6366f1 !important;
            }

            /* Custom Buttons that bypass JIT compiler */
            .btn-primary { background-color: #3b82f6 !important; color: #ffffff !important; padding: 0.5rem 1rem; border-radius: 0.375rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; border: none !important; cursor: pointer; transition: background-color 0.2s; }
            .btn-primary:hover { background-color: #2563eb !important; }
            .btn-success { background-color: #10b981 !important; color: #ffffff !important; padding: 0.5rem 1rem; border-radius: 0.375rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; border: none !important; cursor: pointer; transition: background-color 0.2s; }
            .btn-success:hover { background-color: #059669 !important; }

            /* Fix for SVG icons and Dropdowns */
            svg.fill-current { fill: #cbd5e1 !important; }
            .shadow-sm, .shadow { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5) !important; }

            /* specific pagination fixes */
            .bg-white[aria-current="page"] { background-color: #3b82f6 !important; color: white !important; }

            /* ===== SIDEBAR LAYOUT ===== */
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: var(--sidebar-width);
                background-color: var(--sidebar-bg);
                border-right: 1px solid var(--sidebar-border);
                z-index: 40;
                display: flex;
                flex-direction: column;
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                overflow-y: auto;
                overflow-x: hidden;
            }

            .sidebar::-webkit-scrollbar { width: 4px; }
            .sidebar::-webkit-scrollbar-track { background: transparent; }
            .sidebar::-webkit-scrollbar-thumb { background: #334155; border-radius: 2px; }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background-color: rgba(0, 0, 0, 0.6);
                backdrop-filter: blur(4px);
                z-index: 35;
                transition: opacity 0.3s ease;
            }

            .sidebar-brand {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 20px 20px 16px;
                border-bottom: 1px solid var(--sidebar-border);
            }

            .sidebar-brand-text {
                font-size: 1.125rem;
                font-weight: 700;
                color: #ffffff;
                letter-spacing: -0.025em;
            }

            .sidebar-brand-sub {
                font-size: 0.7rem;
                font-weight: 500;
                color: #64748b;
                text-transform: uppercase;
                letter-spacing: 0.1em;
            }

            .sidebar-section-label {
                padding: 20px 20px 8px;
                font-size: 0.65rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                color: #475569;
            }

            .sidebar-nav {
                flex: 1;
                padding: 8px 12px;
            }

            .sidebar-link {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 10px 12px;
                margin-bottom: 2px;
                border-radius: 8px;
                color: var(--sidebar-text);
                text-decoration: none;
                font-size: 0.875rem;
                font-weight: 500;
                transition: all 0.15s ease;
                border-left: 3px solid transparent;
            }

            .sidebar-link:hover {
                background-color: rgba(255, 255, 255, 0.05);
                color: var(--sidebar-text-hover);
            }

            .sidebar-link.active {
                background-color: var(--sidebar-active-bg);
                color: var(--sidebar-active-text);
                border-left-color: var(--sidebar-active-border);
            }

            .sidebar-link .sidebar-icon {
                width: 20px;
                height: 20px;
                flex-shrink: 0;
                opacity: 0.7;
            }

            .sidebar-link:hover .sidebar-icon,
            .sidebar-link.active .sidebar-icon {
                opacity: 1;
            }

            .sidebar-footer {
                padding: 16px;
                border-top: 1px solid var(--sidebar-border);
                margin-top: auto;
            }

            .sidebar-user {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 10px 8px;
                border-radius: 8px;
                transition: background-color 0.15s ease;
            }

            .sidebar-user:hover {
                background-color: rgba(255, 255, 255, 0.05);
            }

            .sidebar-avatar {
                width: 36px;
                height: 36px;
                border-radius: 8px;
                background: linear-gradient(135deg, #6366f1, #8b5cf6);
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                font-weight: 700;
                font-size: 0.875rem;
                color: white;
            }

            .sidebar-user-name {
                font-size: 0.875rem;
                font-weight: 600;
                color: #e2e8f0;
                line-height: 1.2;
            }

            .sidebar-user-role {
                font-size: 0.7rem;
                color: #64748b;
                text-transform: capitalize;
            }

            /* ===== MAIN CONTENT AREA ===== */
            .main-wrapper {
                transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .topbar {
                position: sticky;
                top: 0;
                z-index: 30;
                height: var(--topbar-height);
                background-color: rgba(15, 23, 42, 0.8) !important;
                backdrop-filter: blur(12px);
                border-bottom: 1px solid #1e293b;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 24px;
            }

            .topbar-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
                border-radius: 8px;
                border: 1px solid #334155;
                background: transparent;
                color: #94a3b8;
                cursor: pointer;
                transition: all 0.15s ease;
            }

            .topbar-toggle:hover {
                background-color: rgba(255, 255, 255, 0.05);
                color: #f1f5f9;
            }

            /* Desktop: sidebar visible, content shifts */
            @media (min-width: 1024px) {
                .sidebar { transform: translateX(0) !important; }
                .main-wrapper { margin-left: var(--sidebar-width); }
                .mobile-toggle { display: none !important; }
                .sidebar-overlay { display: none !important; }
            }

            /* Mobile: sidebar hidden by default */
            @media (max-width: 1023px) {
                .sidebar {
                    transform: translateX(-100%);
                }
                .sidebar.sidebar-open {
                    transform: translateX(0);
                }
                .main-wrapper {
                    margin-left: 0;
                }
            }

            /* User dropdown in topbar */
            .user-dropdown-btn {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 6px 12px;
                border-radius: 8px;
                border: 1px solid #334155;
                background: transparent;
                color: #e2e8f0;
                cursor: pointer;
                font-size: 0.875rem;
                font-weight: 500;
                transition: all 0.15s ease;
            }

            .user-dropdown-btn:hover {
                background-color: rgba(255, 255, 255, 0.05);
            }

            .user-dropdown-menu {
                position: absolute;
                right: 0;
                top: 100%;
                margin-top: 8px;
                width: 200px;
                background-color: #1e293b;
                border: 1px solid #334155;
                border-radius: 8px;
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
                padding: 4px;
                z-index: 50;
            }

            .user-dropdown-menu a,
            .user-dropdown-menu button {
                display: flex;
                align-items: center;
                gap: 8px;
                width: 100%;
                padding: 8px 12px;
                border-radius: 6px;
                color: #94a3b8;
                font-size: 0.875rem;
                text-decoration: none;
                background: none !important;
                border: none !important;
                cursor: pointer;
                text-align: left;
                transition: all 0.15s ease;
            }

            .user-dropdown-menu a:hover,
            .user-dropdown-menu button:hover {
                background-color: rgba(255, 255, 255, 0.05) !important;
                color: #f1f5f9;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100" x-data="{ sidebarOpen: false }">

            <!-- ===== MOBILE OVERLAY ===== -->
            <div
                x-show="sidebarOpen"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="sidebarOpen = false"
                class="sidebar-overlay lg:hidden"
                style="display: none;"
            ></div>

            <!-- ===== SIDEBAR ===== -->
            <aside class="sidebar" :class="{ 'sidebar-open': sidebarOpen }">
                <!-- Brand -->
                <div class="sidebar-brand">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div>
                        <div class="sidebar-brand-text">SIM Inventaris</div>
                        <div class="sidebar-brand-sub">Management System</div>
                    </div>
                    <!-- Close button (mobile only) -->
                    <button @click="sidebarOpen = false" class="lg:hidden" style="margin-left:auto;color:#64748b;padding:4px;border-radius:6px;border:none;background:none;cursor:pointer;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="sidebar-nav">
                    <div class="sidebar-section-label">Menu Utama</div>

                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        Dashboard
                    </a>

                    @if(auth()->user()->role === 'admin')
                    <div class="sidebar-section-label" style="margin-top:12px;">Manajemen</div>

                    <!-- Kategori -->
                    <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                        </svg>
                        Kategori
                    </a>

                    <!-- Barang -->
                    <a href="{{ route('items.index') }}" class="sidebar-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                        Barang
                    </a>
                    @endif

                    <div class="sidebar-section-label" style="margin-top:12px;">Transaksi</div>

                    <!-- Transaksi Stok -->
                    <a href="{{ route('stocks.index') }}" class="sidebar-link {{ request()->routeIs('stocks.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                        </svg>
                        Transaksi Stok
                    </a>

                    <!-- Laporan -->
                    <a href="{{ route('laporan.index') }}" class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        Laporan
                    </a>
                </nav>

                <!-- Sidebar Footer / User Info -->
                <div class="sidebar-footer">
                    <div class="sidebar-user">
                        <div class="sidebar-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div style="min-width:0;flex:1;">
                            <div class="sidebar-user-name" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ Auth::user()->name }}</div>
                            <div class="sidebar-user-role">{{ Auth::user()->role ?? 'User' }}</div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- ===== MAIN CONTENT ===== -->
            <div class="main-wrapper">
                <!-- Top Bar -->
                <div class="topbar">
                    <div style="display:flex;align-items:center;gap:16px;">
                        <!-- Mobile Toggle -->
                        <button @click="sidebarOpen = !sidebarOpen" class="topbar-toggle mobile-toggle">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>

                        <!-- Page Heading -->
                        @isset($header)
                            <div style="font-size:1.125rem;font-weight:600;color:#f1f5f9;">
                                {{ $header }}
                            </div>
                        @endisset
                    </div>

                    <!-- Right side: user dropdown -->
                    <div x-data="{ userOpen: false }" style="position:relative;">
                        <button @click="userOpen = !userOpen" class="user-dropdown-btn">
                            <div style="width:28px;height:28px;border-radius:6px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:700;font-size:0.75rem;color:white;">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ Auth::user()->name }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" style="color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div
                            x-show="userOpen"
                            @click.outside="userOpen = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 transform scale-95"
                            x-transition:enter-end="opacity-100 transform scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 transform scale-100"
                            x-transition:leave-end="opacity-0 transform scale-95"
                            class="user-dropdown-menu"
                            style="display: none;"
                        >
                            <a href="{{ route('profile.edit') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                                Profile
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                    </svg>
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Page Content -->
                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
