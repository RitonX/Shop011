

<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
     <meta name="enamad" content="63197879" /> 
    <title>{{ config('app.name', 'فروشگاه') }} @isset($title)- {{ $title }}@endisset</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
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
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between gap-4">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center gap-3 flex-shrink-0">
            <!-- <div class=" bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center"> -->
            <x-authentication-card-logo />
            <!-- </div> -->
            <!-- <span class="text-xl font-bold text-gray-800">{{ config('app.name') }}</span> -->
        </a>

        <!-- Search Bar -->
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
         <!-- Cart Icon -->
        <div class="relative">
            <a href="{{ route('orders.create') }}" 
            class="relative inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span id="cart-badge" 
                    class="hidden absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                    0
                </span>
            </a>
        </div>
       
        @auth
            <a href="{{ route('profile.edit') }}"
            class="hidden md:flex items-center gap-2 text-sm text-gray-600 hover:text-indigo-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                پروفایل
            </a>
        @endauth


        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="hidden md:flex items-center gap-2 text-sm text-gray-600 hover:text-red-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    خروج
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            @endauth

            <!-- Mobile Menu Button -->
            <button type="button" id="mobileMenuBtn"
                    class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors">
                <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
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
         class="md:hidden hidden border-t border-gray-100 bg-white max-h-[80vh] overflow-y-auto">

        <!-- Mobile Search -->
        <form action="{{ route('products.index') }}" method="GET" class="p-4 border-b border-gray-100">
            <div class="flex rounded-xl overflow-hidden border-2 border-indigo-200">
                <input type="text" name="search"
                       value="{{ request('search') }}"
                       placeholder="جستجو..."
                       class="flex-1 px-4 py-2.5 text-sm outline-none">
                <button type="submit" class="bg-indigo-600 text-white px-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                    </svg>
                </button>
            </div>
        </form>

        <ul class="py-2">
            <li>
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 text-gray-700">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    خانه
                </a>
            </li>
            <li>
                <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 text-gray-700">
                    همه محصولات
                </a>
            </li>

            @foreach($menuCategories as $parent)
            <li x-data="{ open: false }">
                <button type="button" @click="open = !open"
                        class="w-full flex items-center justify-between px-4 py-3 hover:bg-gray-50 text-gray-700">
                    <span class="flex items-center gap-3">
                        @if($parent->image)
                            <img src="{{ Storage::url($parent->image) }}" alt="{{ $parent->name }}"
                                 class="w-6 h-6 rounded object-cover">
                        @endif
                        {{ $parent->name }}
                    </span>
                    @if($parent->children->count() > 0)
                        <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': open}"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    @endif
                </button>

                @if($parent->children->count() > 0)
                <div x-show="open" x-collapse class="bg-gray-50">
                    @foreach($parent->children as $child)
                    <div>
                        <a href="{{ route('products.index', ['category' => $child->id]) }}"
                           class="flex items-center gap-3 pr-8 py-2.5 text-sm font-medium text-gray-700 hover:text-indigo-600">
                            {{ $child->name }}
                        </a>
                        @foreach($child->children as $grandchild)
                        <a href="{{ route('products.index', ['category' => $grandchild->id]) }}"
                           class="flex items-center gap-3 pr-14 py-2 text-xs text-gray-500 hover:text-indigo-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                            {{ $grandchild->name }}
                        </a>
                        @endforeach
                    </div>
                    @endforeach
                </div>
                @endif
            </li>
            @endforeach
        </ul>
    </div>

</header>

<!-- ===== PAGE CONTENT ===== -->
<main class="min-h-screen">
    {{ $slot }}
</main>

<!-- ===== FOOTER ===== -->
<footer class="bg-gray-800 text-gray-300 mt-16">
    <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-4 gap-8">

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
                
                <!-- ساماندهی -->
                <!--<a referrerpolicy="origin" target="_blank"-->
                <!--   href="https://logo.samandehi.ir/Verify.aspx?id=YOUR_SAMANDEHI_ID&p=1">-->
                <!--    <img src="https://logo.samandehi.ir/logo.aspx?id=YOUR_SAMANDEHI_ID"-->
                <!--         alt="Samandehi" class="w-28 mx-auto">-->
                <!--</a>-->

            </div>
        </div>

    </div>

    <div class="border-t border-gray-700 py-4 text-center text-xs text-gray-500">
        تمام حقوق محفوظ است © {{ date('Y') }}
    </div>
</footer>


@stack('modals')
@livewireScripts

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu    = document.getElementById('mobileMenu');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');
        });
    }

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
@auth
<script>
document.addEventListener('DOMContentLoaded', function () {
    const CART_KEY = 'cart_user_{{ auth()->id() }}';
    const badge    = document.getElementById('cart-badge');

    function updateBadge() {
        try {
            const saved = localStorage.getItem(CART_KEY);
            if (!saved || !badge) return;

            const items = JSON.parse(saved);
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
        } catch (e) {
            console.error(e);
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
@endauth

</body>
</html>




