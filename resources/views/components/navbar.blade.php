<!-- Navigation -->
<nav class="sticky top-0 z-50 w-full px-4 pt-4 sm:px-6 lg:px-10 flex flex-col items-center">
    <header
        class="relative w-full max-w-7xl bg-white/90 dark:bg-slate-900/90 backdrop-blur-md rounded-[2rem] shadow-soft border border-gray-100 dark:border-white/5 flex items-center justify-between px-5 md:px-8 py-3 transition-all">

        <div class="flex items-center gap-3 shrink-0">
            <div
                class="flex items-center justify-center size-10 rounded-full bg-primary text-white shadow-md shadow-primary/20">
                <span class="material-symbols-outlined text-2xl">handyman</span>
            </div>
            <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight block hover:text-primary transition-colors">Prokar<span
                    class="text-primary">Elektronik</span></a>
        </div>

        <div class="hidden md:flex items-center gap-6 lg:gap-10 mx-6">
            <a class="text-sm font-bold text-gray-600 dark:text-gray-300 hover:text-primary transition-colors"
                href="{{ route('product') }}">Produk</a>
            <a class="text-sm font-bold text-gray-600 dark:text-gray-300 hover:text-primary transition-colors"
                href="#">Jual</a>
            <a class="text-sm font-bold text-gray-600 dark:text-gray-300 hover:text-primary transition-colors"
                href="#">Servis</a>
            <a class="text-sm font-bold text-gray-600 dark:text-gray-300 hover:text-primary transition-colors"
                href="#">Status</a>
        </div>

        <div class="hidden md:flex items-center gap-3 max-w-xl justify-end flex-1">
            <div class="relative flex-1 group max-w-[280px]">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors text-[20px]">search</span>
                <input
                    class="w-full bg-gray-100 dark:bg-slate-800 border-none rounded-full py-2.5 pl-10 pr-4 text-sm focus:ring-2 focus:ring-primary/20 transition-all outline-none placeholder:text-gray-400"
                    placeholder="Cari produk..." type="text">
            </div>
                    <a href="{{ route('cart') }}"
                        class="flex items-center justify-center size-10 rounded-full bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                    </a>
            
            @auth
                <!-- Profile Dropdown -->
                <div class="relative" x-data="{ open: false }" @click.away="open = false">
                    <button @click="open = !open" 
                        class="flex items-center gap-2 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 px-3 py-2 rounded-full text-sm font-medium transition-colors">
                        <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg">person</span>
                        </div>
                        <span class="text-gray-900 dark:text-white">{{ auth()->user()->name }}</span>
                        <span class="material-symbols-outlined text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                    </button>
                    
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 py-2 z-50">
                        <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-700">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" 
                            class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700">
                            <span class="material-symbols-outlined text-lg">settings</span>
                            Pengaturan
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="w-full" onsubmit="return confirm('Apakah Anda yakin ingin logout?')">
                            @csrf
                            <button type="submit" 
                                class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20">
                                <span class="material-symbols-outlined text-lg">logout</span>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                    class="bg-primary hover:bg-primary-dark text-white px-5 py-2.5 rounded-full text-sm font-bold transition-all hover:shadow-lg hover:shadow-primary/30">
                    Login
                </a>
            @endauth
        </div>

        <button id="mobile-menu-btn"
            class="md:hidden flex items-center justify-center size-10 rounded-full bg-gray-100 dark:bg-slate-800 text-gray-900 hover:bg-gray-200 transition-colors">
            <span id="menu-icon" class="material-symbols-outlined">menu</span>
        </button>
    </header>

    <!-- Mobile Menu -->
    <div id="mobile-menu"
        class="hidden w-full max-w-7xl mt-2 bg-white dark:bg-slate-900 rounded-[2rem] shadow-xl border border-gray-100 dark:border-gray-800 p-6 flex-col gap-4 overflow-hidden origin-top animate-fade-in-down md:hidden">
        <div class="relative w-full group">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary">search</span>
            <input class="w-full bg-gray-100 dark:bg-slate-800 border-none rounded-2xl py-3 pl-12 pr-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none" placeholder="Cari layanan..." type="text">
        </div>
        <div class="flex flex-col gap-2">
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 font-bold text-gray-700 dark:text-gray-200" href="{{ route('product') }}">Produk</a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 font-bold text-gray-700 dark:text-gray-200" href="#">Jual</a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 font-bold text-gray-700 dark:text-gray-200" href="#">Servis</a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 font-bold text-gray-700 dark:text-gray-200" href="#">Status</a>
        </div>
        <hr class="border-gray-100 dark:border-gray-800">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('cart') }}" class="flex items-center gap-2 px-4 py-3 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 font-bold text-gray-700 dark:text-gray-200 flex-1">Keranjang</a>
            @auth
                <div class="flex-1">
                    <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-gray-50 dark:bg-slate-700">
                        <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg">person</span>
                        </div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ auth()->user()->name }}</p>
                    </div>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700 rounded-xl">
                            <span class="material-symbols-outlined text-lg">settings</span>Pengaturan
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="w-full" onsubmit="return confirm('Apakah Anda yakin ingin logout?')">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl">
                                <span class="material-symbols-outlined text-lg">logout</span>Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="bg-primary text-white px-6 py-3 rounded-xl font-bold flex-1 text-center shadow-lg shadow-primary/20">Login</a>
            @endauth
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');

        if (mobileMenuBtn && mobileMenu && menuIcon) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                if (mobileMenu.classList.contains('hidden')) {
                    menuIcon.textContent = 'menu';
                    mobileMenuBtn.classList.remove('bg-gray-200');
                } else {
                    menuIcon.textContent = 'close';
                    mobileMenuBtn.classList.add('bg-gray-200');
                }
            });
        }
    });
</script>