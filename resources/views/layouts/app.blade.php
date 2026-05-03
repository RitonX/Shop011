<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="enamad" content="63197879" /> 
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <title>{{ config('app.name', 'فروشگاه') }} @isset($title)- {{ $title }}@endisset</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        /* رفع مشکل کلیک روی سلکت باکس‌ها در موبایل */
        select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: left 0.75rem center;
            background-size: 1em;
            padding-left: 2.5rem !important;
        }
        
        /* اطمینان از کلیک‌خور بودن در لایه‌های مختلف */
        .lg\:sticky {
            z-index: 10 !important;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">

<!-- ===== HEADER ===== -->
<header class="bg-white shadow-md sticky top-0 z-50">

    <!-- Top Bar -->
    <div class="bg-indigo-700 text-white text-sm py-2 px-4 hidden md:block">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <span> ثبت سفارش عمده آنی لیا</span>
            <div class="flex items-center gap-4">
                <a href="tel:09114190909" class="hover:text-white transition-colors">09114190909</a> <span>📞</span>
                @auth
                    <span>{{ Auth::user()->name }} ، خوش آمدید</span>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <div class="max-w-7xl mx-auto px-4 py-2 md:py-4 flex items-center justify-between gap-4">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center gap-3 flex-shrink-0">
            <x-authentication-card-logo />
        </a>

        <!-- Search Bar (Desktop) -->
        <form action="{{ route('products.index') }}" method="GET"
              class="flex-1 max-w-xl hidden md:flex">
            <div class="flex w-full rounded-xl overflow-hidden border-2 border-indigo-200 focus-within:border-indigo-500 transition-colors">
                <input type="text" name="search"
                       value="{{ request('search') }}"
                       placeholder="جستجو در محصولات..."
                       class="flex-1 px-4 py-2.5 text-sm outline-none bg-white">
                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                    </svg>
                </button>
            </div>
        </form>

        <!-- Actions -->
        <div class="flex items-center gap-3">
            <button type="button" onclick="openMobileMenu(true)"
                    class="md:hidden inline-flex items-center p-2 text-gray-600 hover:text-indigo-600 transition-colors">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </button>
            <!-- Desktop/Mobile Cart Icon -->
            <div class="relative">
                <a href="{{ route('orders.create') }}" 
                class="relative inline-flex items-center p-2 text-gray-600 hover:text-indigo-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span id="cart-badge" 
                        class="hidden absolute top-0 right-0 bg-red-500 text-white text-[10px] font-bold rounded-full h-4 w-4 flex items-center justify-center">
                        0
                    </span>
                </a>
            </div>
       
            <!-- Desktop Profile & Dashboard -->
            @auth
                <div class="hidden md:block relative" id="userMenuWrapper">
                    <button type="button" id="userMenuButton"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-gray-200 bg-white text-gray-700 hover:border-indigo-300 hover:text-indigo-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div id="userMenuDropdown"
                         class="hidden absolute left-0 mt-2 w-56 bg-white border border-gray-100 rounded-2xl shadow-xl overflow-hidden z-50">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-gray-50">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            داشبورد
                        </a>
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-gray-50">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                </svg>
                                پنل مدیریت
                            </a>
                        @endif
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-gray-50">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            پروفایل
                        </a>
                        <button type="button"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                class="w-full text-right flex items-center gap-2 px-4 py-3 text-sm text-red-600 hover:bg-red-50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            خروج
                        </button>
                    </div>
                </div>
            @endauth

            <!-- Desktop & Mobile Logout/Login -->
            @auth
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="md:hidden flex items-center gap-2 text-sm text-red-500 hover:text-red-600 transition-colors">
                    <svg class="w-6 h-6 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span class="hidden md:inline">خروج</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            @else
                <!-- Login Button (Desktop & Mobile) -->
                <a href="{{ route('login') }}" class="flex items-center gap-2 text-sm text-gray-600 hover:text-indigo-600 transition-colors">
                    <svg class="w-6 h-6 md:w-5 md:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    <span class="hidden md:inline">ورود / ثبت‌نام</span>
                </a>
            @endauth
        </div>
    </div>

    <!-- ===== MEGA MENU NAV ===== -->
    <nav class="border-t border-gray-100 hidden md:block bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <ul class="flex items-center gap-1">

                <!-- Home -->
                <li>
                    <a href="{{ route('home') }}"
                       class="flex items-center gap-2 px-4 py-3 text-sm font-medium
                              {{ request()->routeIs('home') ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-gray-700 hover:text-indigo-600' }}
                              transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        خانه
                    </a>
                </li>

                <!-- All Products -->
                <li>
                    <a href="{{ route('products.index') }}"
                       class="flex items-center gap-2 px-4 py-3 text-sm font-medium
                              {{ request()->routeIs('products.index') && !request('category') ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-gray-700 hover:text-indigo-600' }}
                              transition-colors">
                        همه محصولات
                    </a>
                </li>

                <!-- Dynamic Categories Mega Menu -->
                @php
                    $menuCategories = \App\Models\Category::with(['children.children'])
                        ->whereNull('parent_id')
                        ->get();
                @endphp

                @foreach($menuCategories as $parent)
                    <li class="relative group">
                        <!-- Parent Category -->
                        <a href="{{ route('products.index', ['category' => $parent->id]) }}"
                           class="flex items-center gap-1 px-4 py-3 text-sm font-medium text-gray-700
                                  hover:text-indigo-600 transition-colors group-hover:text-indigo-600
                                  {{ request('category') == $parent->id ? 'text-indigo-600 border-b-2 border-indigo-600' : '' }}">
                            {{ $parent->name }}
                            @if($parent->children->count() > 0)
                                <svg class="w-3.5 h-3.5 transition-transform group-hover:rotate-180"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                          d="M19 9l-7 7-7-7"/>
                                </svg>
                            @endif
                        </a>

                        <!-- Mega Menu Dropdown -->
                        @if($parent->children->count() > 0)
                        <div class="absolute top-full right-0 hidden group-hover:block
                                    bg-white shadow-2xl border border-gray-100 rounded-b-2xl
                                    min-w-[580px] p-6 z-50
                                    animate-fade-in">

                            <!-- Dropdown Header -->
                            <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                                <h3 class="font-bold text-gray-800 text-base">{{ $parent->name }}</h3>
                                <a href="{{ route('products.index', ['category' => $parent->id]) }}"
                                   class="text-xs text-indigo-600 hover:underline">
                                    مشاهده همه ←
                                </a>
                            </div>

                            <!-- Children Grid -->
                            <div class="grid grid-cols-3 gap-4">
                                @foreach($parent->children as $child)
                                <div>
                                    <!-- Child Header -->
                                    <a href="{{ route('products.index', ['category' => $child->id]) }}"
                                       class="flex items-center gap-2 font-semibold text-gray-800
                                              hover:text-indigo-600 transition-colors text-sm mb-2">
                                        @if($child->image)
                                            <img src="{{ Storage::url($child->image) }}"
                                                 alt="{{ $child->name }}"
                                                 class="w-6 h-6 rounded object-cover">
                                        @else
                                            <div class="w-6 h-6 rounded bg-indigo-100 flex items-center justify-center">
                                                <svg class="w-3.5 h-3.5 text-indigo-600" fill="none"
                                                     stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        {{ $child->name }}
                                    </a>

                                    <!-- Grandchildren -->
                                    @if($child->children->count() > 0)
                                    <ul class="space-y-1 pr-3 border-r-2 border-indigo-100">
                                        @foreach($child->children as $grandchild)
                                        <li>
                                            <a href="{{ route('products.index', ['category' => $grandchild->id]) }}"
                                               class="text-xs text-gray-500 hover:text-indigo-600
                                                      transition-colors flex items-center gap-1">
                                                <span class="w-1 h-1 rounded-full bg-gray-400"></span>
                                                {{ $grandchild->name }}
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </li>
                @endforeach

            </ul>
        </div>
    </nav>

    <!-- ===== MOBILE MENU ===== -->
<div id="mobileMenu"
     class="md:hidden hidden border-t border-gray-100 bg-white z-50">
    <div class="p-4">
        <div class="flex items-center gap-2">
            <form action="{{ route('products.index') }}" method="GET" class="flex-1">
                <div class="flex w-full rounded-2xl overflow-hidden border-2 border-indigo-200 focus-within:border-indigo-500 transition-colors">
                    <input type="text" name="search"
                           value="{{ request('search') }}"
                           placeholder="جستجو در محصولات..."
                           class="flex-1 px-4 py-3 text-base outline-none bg-white">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                        </svg>
                    </button>
                </div>
            </form>
            <button type="button" onclick="closeMobileMenu()" class="p-2 text-gray-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        @php
            $chipStyles = [
                'bg-rose-50 text-rose-700 border-rose-200',
                'bg-amber-50 text-amber-700 border-amber-200',
                'bg-emerald-50 text-emerald-700 border-emerald-200',
                'bg-sky-50 text-sky-700 border-sky-200',
                'bg-indigo-50 text-indigo-700 border-indigo-200',
                'bg-fuchsia-50 text-fuchsia-700 border-fuchsia-200',
            ];
        @endphp

        <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ route('products.index', request()->except('page', 'category')) }}"
               class="px-4 py-2 rounded-full border font-bold text-sm bg-gray-50 text-gray-700 border-gray-200">
                همه
            </a>
            @foreach($menuCategories as $parent)
                @php $style = $chipStyles[$loop->index % count($chipStyles)]; @endphp
                <a href="{{ route('products.index', array_merge(request()->except('page', 'category'), ['category' => $parent->id])) }}"
                   class="px-4 py-2 rounded-full border font-bold text-sm {{ $style }}">
                    {{ $parent->name }}
                </a>
            @endforeach
        </div>
    </div>
</div>

</header>


<!-- ===== PAGE CONTENT ===== -->
<main class="min-h-screen">
    {{ $slot }}
</main>

<x-toast />

<!-- ===== FOOTER ===== -->
<footer class="bg-gray-800 text-gray-300 mt-16 md:mb-0 mb-16">
    <!-- Mobile Footer -->
    <div class="md:hidden py-6 flex flex-col items-center justify-center space-y-3 text-center">
        <h3 class="text-white font-bold text-base">ثبت سفارش عمده آنی لیا</h3>
        <p class="text-sm text-gray-400">استعلام آنی قیمت ها</p>
        <a referrerpolicy='origin' target='_blank' href='https://trustseal.enamad.ir/?id=720021&Code=3Tnz8d0k0dIkDcsB3qDu5hvmuqLH579w' class="mt-2">
            <img referrerpolicy='origin' src='https://trustseal.enamad.ir/logo.aspx?id=720021&Code=3Tnz8d0k0dIkDcsB3qDu5hvmuqLH579w' alt='اینماد' style='cursor:pointer; width: 60px;' code='3Tnz8d0k0dIkDcsB3qDu5hvmuqLH579w'>
        </a>
    </div>

    <!-- Desktop Footer -->
    <div class="hidden md:grid max-w-7xl mx-auto px-4 py-10 grid-cols-1 md:grid-cols-4 gap-8">
        <div>
            <h3 class="text-white font-bold text-lg mb-3">{{ config('app.name') }}</h3>
            <p class="text-sm leading-relaxed text-gray-400">
                استعلام آنی قیمت ها 
            </p>
        </div>

        <div>
            <h3 class="text-white font-semibold mb-3">دسترسی سریع</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">خانه</a></li>
                <li><a href="{{ route('products.index') }}" class="hover:text-white transition-colors">محصولات</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-white font-semibold mb-3">تماس با ما</h3>
            <p class="text-sm text-gray-400">
                📞
                <a href="tel:09114190909" class="hover:text-white transition-colors">09114190909</a>
                -
                <a href="tel:09390279615" class="hover:text-white transition-colors">09390279615</a>
            </p>
        </div>

        <!-- نماد اعتماد -->
        <div>
            <h3 class="text-white font-semibold mb-3">نماد اعتماد</h3>
            <div class="space-y-3">
                <!-- اینماد -->
                <a referrerpolicy='origin' target='_blank' href='https://trustseal.enamad.ir/?id=720021&Code=3Tnz8d0k0dIkDcsB3qDu5hvmuqLH579w'><img referrerpolicy='origin' src='https://trustseal.enamad.ir/logo.aspx?id=720021&Code=3Tnz8d0k0dIkDcsB3qDu5hvmuqLH579w' alt='' style='cursor:pointer' code='3Tnz8d0k0dIkDcsB3qDu5hvmuqLH579w'></a>
            </div>
        </div>
    </div>

    <div class="hidden md:block border-t border-gray-700 py-4 text-center text-xs text-gray-500">
        تمام حقوق محفوظ است © {{ date('Y') }}
    </div>
</footer>

{{-- ================= MOBILE BOTTOM NAV (APP STYLE) ================= --}}
<div class="md:hidden fixed bottom-0 left-0 right-0 bg-white shadow-[0_-8px_20px_rgba(0,0,0,0.1)] z-[60] h-20 border-t border-gray-100 flex items-center justify-around px-2 rounded-t-2xl pb-2">
    
    {{-- 1. پروفایل --}}
    <a href="{{ route('profile.edit') }}" class="flex flex-col items-center justify-center flex-1 h-full text-gray-500 hover:text-indigo-600 transition-colors {{ request()->routeIs('profile.*') ? 'text-indigo-600' : '' }}">
        <svg class="w-7 h-7 mb-1" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        <span class="text-[11px] font-bold">پروفایل</span>
    </a>

    {{-- 2. داشبورد --}}
    <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center flex-1 h-full text-gray-500 hover:text-indigo-600 transition-colors {{ request()->routeIs('dashboard') ? 'text-indigo-600' : '' }}">
        <svg class="w-7 h-7 mb-1" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span class="text-[11px] font-bold">داشبورد</span>
    </a>

    {{-- 3. خانه (Center Floating) --}}
    <a href="{{ url('/') }}" class="flex flex-col items-center justify-center flex-1 h-full group relative">
        <div class="absolute -top-8 w-14 h-14 bg-indigo-600 text-white rounded-full shadow-xl flex items-center justify-center border-[4px] border-white group-active:scale-90 transition-transform">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
        </div>
        <span class="text-[11px] font-bold text-gray-500 mt-6 {{ request()->is('/') ? 'text-indigo-600' : '' }}">خانه</span>
    </a>

    {{-- 4. محصولات --}}
    <a href="{{ route('products.index') }}" class="flex flex-col items-center justify-center flex-1 h-full text-gray-500 hover:text-indigo-600 transition-colors {{ request()->routeIs('products.*') ? 'text-indigo-600' : '' }}">
        <svg class="w-7 h-7 mb-1" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
        </svg>
        <span class="text-[11px] font-bold">محصولات</span>
    </a>

    {{-- 5. سبد خرید --}}
    <a href="{{ route('orders.create') }}" class="flex flex-col items-center justify-center flex-1 h-full text-gray-500 hover:text-indigo-600 transition-colors {{ request()->routeIs('orders.*') ? 'text-indigo-600' : '' }}">
        <div class="relative">
            <svg class="w-7 h-7 mb-1 mx-auto" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span class="cart-badge hidden absolute -top-1 -right-2 bg-red-500 text-white text-[10px] font-bold rounded-full h-4.5 w-4.5 flex items-center justify-center border-2 border-white">
                0
            </span>
        </div>
        <span class="text-[11px] font-bold">سبد خرید</span>
    </a>

</div>


@stack('modals')
@livewireScripts

<script>
// تابع مدیریت باز و بسته کردن منوی موبایل
function openMobileMenu(focusSearch = false) {
    const menu     = document.getElementById('mobileMenu');
    
    if (menu) {
        menu.classList.remove('hidden');
        
        if (focusSearch) {
            setTimeout(() => {
                const searchInput = menu.querySelector('input[name=search]');
                if (searchInput) searchInput.focus();
            }, 100);
        }
    }
}

function closeMobileMenu() {
    const menu     = document.getElementById('mobileMenu');
    
    if (menu) menu.classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function () {
    const userMenuButton = document.getElementById('userMenuButton');
    const userMenuDropdown = document.getElementById('userMenuDropdown');
    const userMenuWrapper = document.getElementById('userMenuWrapper');

    function closeUserMenu() {
        if (userMenuDropdown) userMenuDropdown.classList.add('hidden');
    }

    if (userMenuButton && userMenuDropdown) {
        userMenuButton.addEventListener('click', function (e) {
            e.preventDefault();
            userMenuDropdown.classList.toggle('hidden');
        });
    }

    document.addEventListener('click', function (e) {
        if (!userMenuWrapper || !userMenuDropdown) return;
        if (!userMenuWrapper.contains(e.target)) {
            closeUserMenu();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeUserMenu();
    });

    // Mobile accordion (بدون Alpine)
    document.querySelectorAll('[data-accordion-btn]').forEach(btn => {
        btn.addEventListener('click', function () {
            const target = document.getElementById(this.dataset.target);
            if (target) target.classList.toggle('hidden');
        });
    });
});
</script>
@stack('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // استفاده از یک کلید ثابت برای سبد خرید تا با لاگین/خروج پاک نشود
    const CART_KEY = 'global_shopping_cart';
    const badges = document.querySelectorAll('.cart-badge');

    function updateBadge() {
        try {
            const saved = localStorage.getItem(CART_KEY);
            if (!saved || badges.length === 0) return;

            const items = JSON.parse(saved);
            
            badges.forEach(badge => {
                if (!Array.isArray(items) || items.length === 0) {
                    badge.classList.add('hidden');
                    return;
                }

                const total = items.reduce((sum, i) => sum + (Number(i.quantity) || 0), 0);

                if (total > 0) {
                    badge.textContent = total;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            });
        } catch (e) {
            console.error('Error updating cart badge:', e);
        }
    }

    // آپدیت اولیه
    updateBadge();

    // گوش دادن به تغییرات localStorage از سایر صفحات
    window.addEventListener('storage', updateBadge);

    // آپدیت هر ۲ ثانیه (برای همین صفحه)
    setInterval(updateBadge, 2000);
});
</script>
</body>
</html>




