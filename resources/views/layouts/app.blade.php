<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2563eb">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="E-Asrama">
    <title>@yield('title', 'E-Asrama') - Sistem Izin Asrama</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/icons/icon-192x192.png">

    <!-- PWA -->
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (via Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f1f5f9;
            min-height: 100vh;
            color: #1e293b;
        }
        
        /* Premium Light Glassmorphism card */
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }
        
        .glow-blue {
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.08);
        }

        .glow-green {
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.05);
        }

        .glow-red {
            box-shadow: 0 10px 30px rgba(239, 68, 68, 0.05);
        }

        /* Force cursor pointer on all interactive elements */
        a, button, select, input[type="checkbox"], input[type="radio"], input[type="submit"], input[type="button"], label[for], [onclick], [role="button"], .cursor-pointer {
            cursor: pointer !important;
        }
    </style>
</head>
<body class="antialiased selection:bg-blue-600 selection:text-white flex flex-col min-h-screen">

    @auth
    @php
        $unreadNotificationCount = Auth::user()->role === 'mahasiswa'
            ? Auth::user()->unreadNotifications()->count()
            : 0;
    @endphp
    <!-- Layout dengan Sidebar untuk User Terautentikasi -->
    <div class="flex flex-col md:flex-row min-h-screen">
        
        <!-- Sidebar -->
        <aside id="sidebar" class="w-full md:w-64 shrink-0 bg-white border-b md:border-b-0 md:border-r border-slate-200 flex flex-col z-40 transition-all duration-300 shadow-sm md:sticky md:top-0 md:h-screen">
            <!-- Sidebar Header / Logo -->
            <div class="h-16 flex items-center justify-between px-6 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="p-1.5 bg-blue-600 rounded-lg text-white font-bold shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0l-3-3m3 3h-7.5" />
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-slate-800">
                        E-Asrama
                    </span>
                </div>
            </div>

            <!-- Profile Info di Sidebar (Hanya Desktop) -->
            <div class="px-6 py-5 border-b border-slate-100 hidden md:block">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-50 border border-blue-100 text-blue-600 rounded-lg flex items-center justify-center font-bold text-sm">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="text-sm font-semibold text-slate-800 truncate">{{ Auth::user()->name }}</span>
                        <span class="text-xs text-blue-600 capitalize font-medium">{{ Auth::user()->role }}</span>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav id="sidebar-menu-items" class="flex-1 px-4 py-6 space-y-1.5 hidden md:block">
                
                @if(Auth::user()->role === 'pengelola')
                    <!-- Menu Pengelola -->
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl transition duration-150 {{ Route::is('admin.dashboard') ? 'bg-blue-600 text-white shadow-sm glow-blue' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 14.25v2.25m3-4.5v4.5m3-6.75v6.75m3-9v9M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 17.75 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25Z" />
                        </svg>
                        Dashboard
                    </a>
                    
                     <a href="{{ route('admin.students.index') }}" 
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl transition duration-150 {{ Route::is('admin.students.index') ? 'bg-blue-600 text-white shadow-sm glow-blue' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 15 19.128ZM8.625 11.25a3.375 3.375 0 1 1 0-6.75 3.375 3.375 0 0 1 0 6.75ZM15.375 12a3.375 3.375 0 1 0 0-6.75 3.375 3.375 0 0 0 0 6.75Z" />
                        </svg>
                        Daftar Mahasiswa
                    </a>

                    <a href="{{ route('admin.sholat.index') }}" 
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl transition duration-150 {{ Route::is('admin.sholat.index') ? 'bg-blue-600 text-white shadow-sm glow-blue' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        Absen Shalat
                    </a>

                    <a href="{{ route('admin.activities.index') }}" 
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl transition duration-150 {{ Route::is('admin.activities.*') ? 'bg-blue-600 text-white shadow-sm glow-blue' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>
                        Custom Absen
                    </a>

                    <a href="{{ route('admin.holiday-checkins.index') }}" 
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl transition duration-150 {{ Route::is('admin.holiday-checkins.*') ? 'bg-blue-600 text-white shadow-sm glow-blue' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                        </svg>
                        Pulang Liburan
                    </a>

                    <a href="{{ route('admin.profile.edit') }}" 
                        class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl transition duration-150 {{ Route::is('admin.profile.edit') ? 'bg-blue-600 text-white shadow-sm glow-blue' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.098.042.196.09.294.145.396.224.871.251 1.258.072l.852-.394a1.125 1.125 0 0 1 1.37.49l.547.947a1.125 1.125 0 0 1-.26 1.43l-.708.583c-.347.286-.514.73-.489 1.182.004.077.006.155.006.233 0 .078-.002.156-.006.233-.025.452.142.896.489 1.182l.708.583a1.125 1.125 0 0 1 .26 1.43l-.547.947a1.125 1.125 0 0 1-1.37.49l-.852-.394c-.387-.18-.862-.152-1.258.072-.098.054-.196.103-.294.145-.396.166-.71.506-.78.93l-.15.894c-.09.543-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.149-.894c-.07-.424-.384-.764-.78-.93a4.22 4.22 0 0 1-.294-.145c-.396-.224-.871-.251-1.258-.072l-.852.394a1.125 1.125 0 0 1-1.37-.49l-.546-.947a1.125 1.125 0 0 1 .26-1.43l.707-.583c.348-.286.514-.73.49-1.182a4.21 4.21 0 0 1 0-.466c.024-.452-.142-.896-.49-1.182l-.707-.583a1.125 1.125 0 0 1-.26-1.43l.546-.947a1.125 1.125 0 0 1 1.37-.49l.852.394c.387.18.862.152 1.258-.072.098-.054.196-.103.294-.145.396-.166.71-.506.78-.93l.15-.894Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        Pengaturan Profil
                    </a>
                @else
                    <!-- Menu Mahasiswa -->
                    <a href="{{ route('student.dashboard') }}" 
                       class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl transition duration-150 {{ Route::is('student.dashboard') ? 'bg-blue-600 text-white shadow-sm glow-blue' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        Dashboard
                    </a>

                    <a href="{{ route('student.sholat.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl transition duration-150 {{ Route::is('student.sholat.index') ? 'bg-blue-600 text-white shadow-sm glow-blue' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        Absen Shalat
                    </a>

                    <a href="{{ route('student.activities.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl transition duration-150 {{ Route::is('student.activities.index') ? 'bg-blue-600 text-white shadow-sm glow-blue' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                        </svg>
                        Absen Kegiatan
                    </a>

                    <a href="{{ route('student.holiday-checkin.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl transition duration-150 {{ Route::is('student.holiday-checkin.*') ? 'bg-blue-600 text-white shadow-sm glow-blue' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                        </svg>
                        Pulang Liburan
                    </a>

                    <a href="{{ route('student.password.edit') }}" 
                       class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl transition duration-150 {{ Route::is('student.password.edit') ? 'bg-blue-600 text-white shadow-sm glow-blue' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        Ganti Password
                    </a>
                @endif
                
            </nav>

            <!-- Sidebar Footer / Keluar -->
            <div class="p-4 border-t border-slate-100 hidden md:block">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 text-sm font-semibold text-slate-700 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 border border-slate-200/80 hover:border-slate-300 rounded-xl transition shadow-sm font-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Area Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Global Top Bar / Navbar (Visible on both Desktop and Mobile) -->
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 z-30 shadow-sm shrink-0">
                <div class="flex items-center gap-4">
                    <!-- Mobile Sidebar Toggle -->
                    <button type="button" onclick="toggleSidebarMenu()" class="md:hidden p-2 text-slate-500 hover:text-slate-800 focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6" id="sidebar-toggle-icon">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <!-- Page Title / Section Title -->
                    <h1 class="text-md md:text-lg font-bold text-slate-800">
                        @yield('page_title', 'Dashboard')
                    </h1>
                </div>

                <!-- Right Side: User Profile / Info -->
                <div class="flex items-center gap-3">
                    @if(Auth::user()->role === 'mahasiswa' && Auth::user()->student)
                        <!-- Notifikasi (ikon atas) -->
                        <a href="{{ route('student.notifications.index') }}" id="notif-bell-btn" title="Notifikasi"
                            class="relative p-2 text-slate-400 hover:text-blue-600 focus:outline-none transition-colors duration-150 cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5.5 h-5.5" id="notif-bell-icon">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                            @if($unreadNotificationCount > 0)
                                <span id="notif-badge" class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 bg-rose-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center">
                                    {{ $unreadNotificationCount > 9 ? '9+' : $unreadNotificationCount }}
                                </span>
                            @else
                                <span id="notif-badge" class="absolute top-1.5 right-1.5 w-2 h-2 bg-amber-500 rounded-full hidden"></span>
                            @endif
                        </a>
                    @endif

                    <!-- Profile Dropdown -->
                    <div class="relative" id="profile-dropdown-wrapper">
                        <button type="button" onclick="toggleProfileDropdown()" class="flex items-center gap-3 focus:outline-none cursor-pointer">
                            <div class="hidden sm:flex flex-col text-right text-xs">
                                <span class="font-bold text-slate-900">{{ Auth::user()->name }}</span>
                                @if(Auth::user()->role === 'mahasiswa' && Auth::user()->student)
                                    <span class="text-slate-500 text-[10px]">
                                        NIM: <strong class="text-slate-700">{{ Auth::user()->student->nim }}</strong> 
                                        • Kamar: <strong class="text-slate-700">{{ Auth::user()->student->dorm_room }}</strong>
                                    </span>
                                @else
                                    <span class="text-blue-600 font-bold capitalize text-[10px]">Pengelola Asrama</span>
                                @endif
                            </div>
                            @if(Auth::user()->role === 'mahasiswa')
                                <div class="w-9 h-9 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-xs shadow shrink-0 hover:ring-2 hover:ring-blue-300 transition">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                            @else
                                <div class="w-9 h-9 bg-blue-50 border border-blue-200 text-blue-600 rounded-lg flex items-center justify-center font-bold text-xs shrink-0 hover:ring-2 hover:ring-blue-200 transition">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                            @endif
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="profile-dropdown-menu" class="hidden absolute right-0 top-full mt-2 w-64 bg-white rounded-xl border border-slate-200 shadow-lg z-50 overflow-hidden transition-all duration-200 opacity-0 translate-y-1" style="transform-origin: top right;">
                            <!-- User Info -->
                            <div class="px-4 py-3 border-b border-slate-100 bg-slate-50/50">
                                <div class="flex items-center gap-3">
                                    @if(Auth::user()->role === 'mahasiswa')
                                        <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-sm shrink-0">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                        </div>
                                    @else
                                        <div class="w-10 h-10 bg-blue-50 border border-blue-200 text-blue-600 rounded-lg flex items-center justify-center font-bold text-sm shrink-0">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Menu Items -->
                            <div class="py-1.5">
                                @if(Auth::user()->role === 'pengelola')
                                    <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition font-medium">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-slate-400">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.43l-1.003.828c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.43l1.004-.827c.292-.24.437-.613.43-.991a6.936 6.936 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.645-.869L9.59 3.94Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        Pengaturan Profil
                                    </a>
                                @else
                                    <a href="{{ route('student.password.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition font-medium">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-slate-400">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                        </svg>
                                        Ganti Password
                                    </a>
                                @endif

                                <!-- Divider -->
                                <div class="border-t border-slate-100 my-1"></div>

                                <!-- Logout -->
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 transition font-semibold">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                        </svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-8 overflow-y-auto">
                @include('partials.flash')

                @yield('content')
            </main>
        </div>

    </div>
    
    <script>
        function toggleSidebarMenu() {
            const menuItems = document.getElementById('sidebar-menu-items');
            const footer = menuItems.nextElementSibling;
            const profile = menuItems.previousElementSibling;
            const toggleIcon = document.getElementById('sidebar-toggle-icon');
            
            const isHidden = menuItems.classList.contains('hidden');
            
            if (isHidden) {
                menuItems.classList.remove('hidden');
                footer.classList.remove('hidden');
                profile.classList.remove('hidden');
                toggleIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />';
            } else {
                menuItems.classList.add('hidden');
                footer.classList.add('hidden');
                profile.classList.add('hidden');
                toggleIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />';
            }
        }

        // Profile Dropdown Toggle
        function toggleProfileDropdown() {
            const menu = document.getElementById('profile-dropdown-menu');
            if (!menu) return;
            
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                // Trigger animation
                requestAnimationFrame(() => {
                    menu.classList.remove('opacity-0', 'translate-y-1');
                    menu.classList.add('opacity-100', 'translate-y-0');
                });
            } else {
                menu.classList.add('opacity-0', 'translate-y-1');
                menu.classList.remove('opacity-100', 'translate-y-0');
                setTimeout(() => menu.classList.add('hidden'), 200);
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('profile-dropdown-wrapper');
            const menu = document.getElementById('profile-dropdown-menu');
            if (!wrapper || !menu) return;
            
            if (!wrapper.contains(e.target)) {
                menu.classList.add('opacity-0', 'translate-y-1');
                menu.classList.remove('opacity-100', 'translate-y-0');
                setTimeout(() => menu.classList.add('hidden'), 200);
            }
        });
    </script>
    
    @else
    <!-- Layout untuk Tamu -->
    <main class="flex-1 p-4 sm:p-6 lg:p-8">
        @yield('content')
    </main>
    @endauth

    <script>
        // Auto-fadeout untuk alert sukses/error setelah 5 detik
        setTimeout(() => {
            ['success-alert', 'error-alert'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.style.opacity = '0';
                    el.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => el.remove(), 500);
                }
            });
        }, 5000);

        // Handler AJAX untuk pagination agar tidak reload penuh
        document.addEventListener('click', function(e) {
            const link = e.target.closest('nav[role="navigation"] a, .pagination a');
            if (!link) return;

            const url = link.getAttribute('href');
            if (!url || url === '#' || url.startsWith('javascript:')) return;

            const container = link.closest('[id^="container-"]');
            if (!container) return;

            e.preventDefault();

            container.style.opacity = '0.5';
            container.style.transition = 'opacity 0.15s ease';

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.text();
                })
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newContainer = doc.getElementById(container.id);

                    if (newContainer) {
                        container.innerHTML = newContainer.innerHTML;
                        window.history.pushState({}, '', url);
                        document.dispatchEvent(new CustomEvent('container-loaded', {
                            detail: { containerId: container.id }
                        }));
                    }
                    container.style.opacity = '1';
                })
                .catch(err => {
                    console.error('AJAX pagination failed:', err);
                    container.style.opacity = '1';
                    window.location.href = url;
                });
        });
    </script>

    <script>
        @if(Auth::check() && Auth::user()->role === 'mahasiswa')
        function initNotifications() {
            console.log('Notification: Initializing...');
            updateBellUI();

            if (!('Notification' in window)) {
                return;
            }

            // Auto-start polling if permission is already granted
            if (Notification.permission === 'granted') {
                console.log('Notification: Permission already granted on load.');
                startPollingStatus();
                subscribeToPush();
            } else if (Notification.permission === 'default') {
                console.log('Notification: Requesting permission automatically on load...');
                // Coba minta izin secara otomatis saat pertama kali masuk dashboard
                Notification.requestPermission().then(async (permission) => {
                    updateBellUI();
                    if (permission === 'granted') {
                        console.log('Notification: Permission granted automatically on load.');
                        startPollingStatus();
                        await subscribeToPush();
                        new Notification("Notifikasi Aktif!", {
                            body: "Anda akan menerima pemberitahuan ketika ada update izin/kegiatan.",
                            icon: "/icons/icon-192x192.png"
                        });
                    }
                });
            } else {
                console.log('Notification: Permission is currently:', Notification.permission);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initNotifications);
        } else {
            initNotifications();
        }

        function updateBellUI() {
            const bellBtn = document.getElementById('notif-bell-btn');
            const bellIcon = document.getElementById('notif-bell-icon');
            const badge = document.getElementById('notif-badge');

            if (!bellBtn || !bellIcon) return;

            if (!('Notification' in window)) {
                console.log('Notification: Web notifications not supported in this browser.');
                return;
            }

            const hasUnreadCount = badge && badge.textContent.trim() !== '';

            if (Notification.permission === 'granted') {
                bellIcon.classList.remove('text-slate-400', 'text-rose-500');
                bellIcon.classList.add('text-blue-600');
                bellBtn.setAttribute('title', 'Notifikasi');
                if (badge && !hasUnreadCount) badge.classList.add('hidden');
            } else if (Notification.permission === 'denied') {
                bellIcon.classList.remove('text-blue-600', 'text-slate-400');
                bellIcon.classList.add('text-rose-500');
                bellBtn.setAttribute('title', 'Notifikasi (izin browser diblokir)');
                if (badge && !hasUnreadCount) {
                    badge.classList.remove('hidden');
                    badge.className = 'absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full';
                }
            } else {
                // default (prompt)
                bellIcon.classList.remove('text-blue-600', 'text-rose-500');
                bellIcon.classList.add('text-slate-400');
                bellBtn.setAttribute('title', 'Notifikasi');
                if (badge && !hasUnreadCount) {
                    badge.classList.remove('hidden');
                    badge.className = 'absolute top-1.5 right-1.5 w-2 h-2 bg-amber-500 rounded-full animate-ping';
                }
            }
        }

        function urlBase64ToUint8Array(base64String) {
            const padding = '='.repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
            const rawData = window.atob(base64);
            const outputArray = new Uint8Array(rawData.length);
            for (let i = 0; i < rawData.length; ++i) outputArray[i] = rawData.charCodeAt(i);
            return outputArray;
        }

        async function subscribeToPush() {
            try {
                if (!('serviceWorker' in navigator) || !('PushManager' in window)) return;
                if (Notification.permission !== 'granted') return;

                const reg = await navigator.serviceWorker.ready;
                const keyRes = await fetch("{{ route('student.notifications.vapid-public-key', [], false) }}", {
                    headers: { 'Accept': 'application/json' }
                });
                if (!keyRes.ok) return;
                const { publicKey } = await keyRes.json();
                if (!publicKey) return;

                let subscription = await reg.pushManager.getSubscription();
                if (!subscription) {
                    subscription = await reg.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey: urlBase64ToUint8Array(publicKey)
                    });
                }

                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                await fetch("{{ route('student.notifications.subscribe', [], false) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf || ''
                    },
                    body: JSON.stringify(subscription)
                });
            } catch (e) {
                console.error('Push subscribe failed:', e);
            }
        }

        function toggleWebNotifications() {
            if (!('Notification' in window)) {
                alert('Browser Anda tidak mendukung notifikasi desktop.');
                return;
            }

            if (Notification.permission === 'granted') {
                subscribeToPush();
                alert('Notifikasi sudah aktif!');
                return;
            }

            Notification.requestPermission().then(async (permission) => {
                updateBellUI();
                if (permission === 'granted') {
                    console.log('Notification: Permission granted by user click.');
                    startPollingStatus();
                    await subscribeToPush();
                    new Notification("Notifikasi Aktif!", {
                        body: "Anda akan menerima pemberitahuan ketika ada kegiatan/izin baru.",
                        icon: "/icons/icon-192x192.png"
                    });
                }
            });
        }

        let pollInterval = null;
        function startPollingStatus() {
            console.log('Notification: Starting status polling...');
            if (pollInterval) clearInterval(pollInterval);

            // Poll immediately on start
            checkLatestPermitStatus();

            // Set interval to poll every 5 seconds (more responsive)
            pollInterval = setInterval(checkLatestPermitStatus, 5000);
        }

        function checkLatestPermitStatus() {
            console.log('Notification: Fetching latest permit status...');
            fetch("{{ route('student.permits.latest-status', [], false) }}")
                .then(response => {
                    if (!response.ok) throw new Error('Failed to fetch status');
                    return response.json();
                })
                .then(data => {
                    console.log('Notification: Fetched data:', data);
                    if (!data.latest) {
                        console.log('Notification: No permit records found.');
                        localStorage.removeItem('last_permit_state');
                        return;
                    }

                    const current = data.latest;
                    const cachedStr = localStorage.getItem('last_permit_state');
                    console.log('Notification: Current permit:', current, 'Cached permit:', cachedStr);
                    
                    if (cachedStr) {
                        const cached = JSON.parse(cachedStr);
                        // Jika ID sama tetapi status berubah
                        if (cached.id === current.id && cached.status !== current.status) {
                            console.log('Notification: Status changed from', cached.status, 'to', current.status);
                            
                            let statusText = current.status === 'approved' ? 'DISETUJUI' : 
                                             (current.status === 'rejected' ? 'DITOLAK' : current.status);
                            
                            let bodyText = `Izin ke "${current.destination}" telah ${statusText}.`;
                            if (current.admin_note) {
                                bodyText += ` Catatan: "${current.admin_note}"`;
                            }

                            if (Notification.permission === 'granted') {
                                try {
                                    new Notification("Pembaruan Izin Asrama", {
                                        body: bodyText,
                                        icon: "https://cdn-icons-png.flaticon.com/512/1827/1827349.png",
                                        tag: 'permit-update-' + current.id
                                    });
                                    console.log('Notification: Notification shown successfully.');
                                } catch (e) {
                                    console.error('Notification: Error showing notification:', e);
                                }
                            }

                            // Reload halaman agar tampilan dashboard terupdate langsung
                            console.log('Notification: Reloading page in 1.5 seconds...');
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        }
                    }

                    // Simpan state terakhir
                    localStorage.setItem('last_permit_state', JSON.stringify({
                        id: current.id,
                        status: current.status
                    }));
                })
                .catch(err => console.error('Notification: Gagal mengecek status izin:', err));
        }
        @endif
    </script>
    @stack('scripts')

    <!-- PWA Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => {
                        console.log('SW registered:', reg.scope);
                        reg.update(); // Paksa update SW ke versi terbaru
                    })
                    .catch(err => console.error('SW registration failed:', err));
            });
        }
    </script>
</body>
</html>
