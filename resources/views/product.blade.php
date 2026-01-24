<x-layout>
    <x-slot name="title">ProkarElektronik - Produk</x-slot>

    <main class="flex-1 w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-20 py-8">
        <div class="mb-8 flex flex-col items-center text-center">
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-gray-900 dark:text-white mb-3">
                Pre-loved Tech, <span class="text-primary">Brand New Feel</span>
            </h1>
            <p class="max-w-2xl text-base md:text-lg text-gray-500 dark:text-gray-400">
                Certified refurbished electronics with a 12-month warranty. Sustainable, affordable, and quality checked.
            </p>
        </div>

        <!-- Filter Section -->
        <div class="sticky top-24 z-40 mb-8">
            <div class="flex gap-3 overflow-x-auto scrollbar-hide sm:justify-center pb-1">
                <button class="flex h-12 shrink-0 items-center justify-center rounded-2xl bg-primary px-6 py-2 text-white shadow-lg shadow-primary/30 transition-all duration-300 hover:-translate-y-0.5 hover:scale-105 hover:shadow-xl cursor-pointer">
                    <span class="text-sm font-bold">Semua Produk</span>
                </button>
                <button class="flex h-12 shrink-0 items-center justify-center rounded-2xl bg-white dark:bg-slate-800 border border-gray-200 dark:border-gray-700 hover:border-primary hover:text-primary px-6 py-2 text-gray-900 dark:text-white shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:scale-105 hover:shadow-lg cursor-pointer">
                    <span class="text-sm font-bold">Laptop</span>
                </button>
                <button class="flex h-12 shrink-0 items-center justify-center rounded-2xl bg-white dark:bg-slate-800 border border-gray-200 dark:border-gray-700 hover:border-primary hover:text-primary px-6 py-2 text-gray-900 dark:text-white shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:scale-105 hover:shadow-lg cursor-pointer">
                    <span class="text-sm font-bold">Smartphone</span>
                </button>
                <button class="flex h-12 shrink-0 items-center justify-center rounded-2xl bg-white dark:bg-slate-800 border border-gray-200 dark:border-gray-700 hover:border-primary hover:text-primary px-6 py-2 text-gray-900 dark:text-white shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:scale-105 hover:shadow-lg cursor-pointer">
                    <span class="text-sm font-bold">TV</span>
                </button>
                <button class="flex h-12 shrink-0 items-center justify-center rounded-2xl bg-white dark:bg-slate-800 border border-gray-200 dark:border-gray-700 hover:border-primary hover:text-primary px-6 py-2 text-gray-900 dark:text-white shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:scale-105 hover:shadow-lg cursor-pointer">
                    <span class="text-sm font-bold">Kulkas</span>
                </button>
                <button class="flex h-12 shrink-0 items-center justify-center rounded-2xl bg-white dark:bg-slate-800 border border-gray-200 dark:border-gray-700 hover:border-primary hover:text-primary px-6 py-2 text-gray-900 dark:text-white shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:scale-105 hover:shadow-lg cursor-pointer">
                    <span class="text-sm font-bold">AC</span>
                </button>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 xl:gap-8 pb-10">
            <!-- Product 1 -->
            <a href="{{ route('product.detail', 1) }}" class="group relative flex flex-col rounded-3xl bg-white dark:bg-slate-800 p-4 shadow-lg transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/15 cursor-pointer">
                <div class="relative aspect-square w-full overflow-hidden rounded-2xl bg-gray-100">
                    <img alt="MacBook Pro" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAn1vgJbnvClxlqqPaFXvDmEgMvSrIj1UkIpi9UlflnGQzmyB5G7IzwxfD2UmbaEXi_-WRSCXiJgLNh0kd7Yu_XEa_k607ynHi3j_pjA3p8tCZfm1Uu5TEQTGVJAQpBCftSlLbYhis0VilJE0lZlwno_WSsZh4oGIWK9gRFFlfnaXce2nIG8d9udL8wZytuNn-B_7hGiY4H9_fe7YkpKB6vw5e3usRIe877FrHqQPX-B_ZkWgjZE-cSWwq9vYYCKdVKDpx2Na60wJc"/>
                    <div class="absolute left-3 top-3 flex items-center gap-1 rounded-full bg-sage/90 backdrop-blur-md px-3 py-1.5 text-xs font-bold text-sage-text shadow-sm">
                        <span class="material-symbols-outlined text-[14px]">verified</span>
                        Grade S
                    </div>
                    <button class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-gray-500 shadow-lg backdrop-blur transition-all hover:bg-primary hover:text-white hover:scale-110 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                        <span class="material-symbols-outlined text-[18px]">favorite</span>
                    </button>
                </div>
                <div class="mt-5 flex flex-1 flex-col px-1 pb-2">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wide text-primary">Laptop</span>
                    </div>
                    <h3 class="text-xl font-bold leading-tight text-gray-900 dark:text-white group-hover:text-primary transition-colors mb-1">MacBook Pro M1 2020</h3>
                    <div class="mt-4 mb-5">
                        <div class="flex items-center gap-2">
                            <span class="block text-sm text-gray-400 line-through">Rp 18.000.000</span>
                            <span class="block text-xs font-bold text-coral-text bg-coral/20 px-2 py-0.5 rounded-full">DISKON 20%</span>
                        </div>
                        <span class="block text-2xl font-bold text-primary mt-1">Rp 14.500.000</span>
                    </div>
                    <div class="mt-auto flex gap-2">
                        <button class="flex-1 rounded-xl bg-primary px-4 py-3 text-sm font-bold text-white transition-all hover:bg-primary/90 hover:shadow-lg hover:shadow-primary/30 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                            Beli Sekarang
                        </button>
                        <button class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white transition-all hover:bg-primary hover:text-white hover:scale-105 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                            <span class="material-symbols-outlined">add_shopping_cart</span>
                        </button>
                    </div>
                </div>
            </a>

            <!-- Product 2 -->
            <a href="{{ route('product.detail', 2) }}" class="group relative flex flex-col rounded-3xl bg-white dark:bg-slate-800 p-4 shadow-lg transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/15 cursor-pointer">
                <div class="relative aspect-square w-full overflow-hidden rounded-2xl bg-gray-100">
                    <img alt="iPhone 13" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAa4f-SUTnvhnsS_MYTZSba64CiTwdt9LQomKkEPdYIgN2SmoFynPVLlE5hhco2xNHE-by5oMjzW_v_QvFdfzNQaD1RmqMnnpYe2En0R1fJP-BMODw6wqQq5Bhv9q6iNQ-R8bmTjpAtS-qh8ASOLa4Qdy3oL8wTeiX15MsqwA9Qx-gw3rjbUS9O3cazIS8MMYNvbxekFnXOqq2XwNPw_I8wHliQqM5Mfv7f91uSmxZ5SudqrbQKBpy9psyoyHwgx3GcphuTqBGLBCA"/>
                    <div class="absolute left-3 top-3 flex items-center gap-1 rounded-full bg-blue-100/90 backdrop-blur-md px-3 py-1.5 text-xs font-bold text-blue-800 shadow-sm">
                        Grade A
                    </div>
                    <button class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-gray-500 shadow-lg backdrop-blur transition-all hover:bg-primary hover:text-white hover:scale-110 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                        <span class="material-symbols-outlined text-[18px]">favorite</span>
                    </button>
                </div>
                <div class="mt-5 flex flex-1 flex-col px-1 pb-2">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wide text-primary">Smartphone</span>
                    </div>
                    <h3 class="text-xl font-bold leading-tight text-gray-900 dark:text-white group-hover:text-primary transition-colors mb-1">iPhone 13 Pro</h3>
                    <div class="mt-4 mb-5">
                        <span class="block text-2xl font-bold text-primary">Rp 11.200.000</span>
                    </div>
                    <div class="mt-auto flex gap-2">
                        <button class="flex-1 rounded-xl bg-primary px-4 py-3 text-sm font-bold text-white transition-all hover:bg-primary/90 hover:shadow-lg hover:shadow-primary/30 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                            Beli Sekarang
                        </button>
                        <button class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white transition-all hover:bg-primary hover:text-white hover:scale-105 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                            <span class="material-symbols-outlined">add_shopping_cart</span>
                        </button>
                    </div>
                </div>
            </a>

            <!-- Product 3 -->
            <a href="{{ route('product.detail', 3) }}" class="group relative flex flex-col rounded-3xl bg-white dark:bg-slate-800 p-4 shadow-lg transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/15 cursor-pointer">
                <div class="relative aspect-square w-full overflow-hidden rounded-2xl bg-gray-100">
                    <img alt="Samsung TV" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBtVIvP5U90e6XsoCPjj28_Evikxw6y1W8MXk3jdTaCVFMWe91VCDut21ZgrPeGSrW5Wry8Oio6HuFZQxkKBsNEYHSRunrPiSCOa5xPYQbd36fy0FH4BRgNk8gc6Py8hq5gNbe6k5S1tNtnfvDnBUHArI-Q4YeC-7Tuy1BTjm0oJi6jNqL8EPXE1jRoHtaIfktwYkmeUzmJs4LeXrwm2RjW8_wCq9uAsd6Cc6Kgkg6C4lpqTgZI0u7Zy74_UX7EpXunQGRmfl4IJ7w"/>
                    <div class="absolute left-3 top-3 flex items-center gap-1 rounded-full bg-coral/90 backdrop-blur-md px-3 py-1.5 text-xs font-bold text-coral-text shadow-sm">
                        Grade B
                    </div>
                    <button class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-gray-500 shadow-lg backdrop-blur transition-all hover:bg-primary hover:text-white hover:scale-110 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                        <span class="material-symbols-outlined text-[18px]">favorite</span>
                    </button>
                </div>
                <div class="mt-5 flex flex-1 flex-col px-1 pb-2">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wide text-primary">TV</span>
                    </div>
                    <h3 class="text-xl font-bold leading-tight text-gray-900 dark:text-white group-hover:text-primary transition-colors mb-1">Samsung 55" 4K Smart TV</h3>
                    <div class="mt-4 mb-5">
                        <div class="flex items-center gap-2">
                            <span class="block text-sm text-gray-400 line-through">Rp 8.000.000</span>
                            <span class="block text-xs font-bold text-coral-text bg-coral/20 px-2 py-0.5 rounded-full">DISKON 31%</span>
                        </div>
                        <span class="block text-2xl font-bold text-primary mt-1">Rp 5.500.000</span>
                    </div>
                    <div class="mt-auto flex gap-2">
                        <button class="flex-1 rounded-xl bg-primary px-4 py-3 text-sm font-bold text-white transition-all hover:bg-primary/90 hover:shadow-lg hover:shadow-primary/30 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                            Beli Sekarang
                        </button>
                        <button class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white transition-all hover:bg-primary hover:text-white hover:scale-105 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                            <span class="material-symbols-outlined">add_shopping_cart</span>
                        </button>
                    </div>
                </div>
            </a>

            <!-- Product 4 -->
            <a href="{{ route('product.detail', 4) }}" class="group relative flex flex-col rounded-3xl bg-white dark:bg-slate-800 p-4 shadow-lg transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/15 cursor-pointer">
                <div class="relative aspect-square w-full overflow-hidden rounded-2xl bg-gray-100">
                    <img alt="LG Fridge" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAlQH9K9_ogUE8dxuWF3bEHzGy9MJEabQVhTeGFOOWXFkoyecZLyNpWJll4-ivVyNagMs2y3zP3xM6NyuRlQAuS0QNJ6x8b-_ZNZfkeO6TF5Zpb8U4HcstGC9b6XxCwQB9AYlToxJCsxLX7Ug_Q2haGmYmMWkYVw50mPMcI80YIorI2smlSESCKk2tiVy51S5zpBPFZ3Ndu1vMVIzgIeJFD0FQD4j-LLGyY9srYOM2Qy60NcfO8d3yshMo7KlKZgsG3FjZwgNyhQLs"/>
                    <div class="absolute left-3 top-3 flex items-center gap-1 rounded-full bg-blue-100/90 backdrop-blur-md px-3 py-1.5 text-xs font-bold text-blue-800 shadow-sm">
                        Grade A
                    </div>
                    <button class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-gray-500 shadow-lg backdrop-blur transition-all hover:bg-primary hover:text-white hover:scale-110 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                        <span class="material-symbols-outlined text-[18px]">favorite</span>
                    </button>
                </div>
                <div class="mt-5 flex flex-1 flex-col px-1 pb-2">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wide text-primary">Kulkas</span>
                    </div>
                    <h3 class="text-xl font-bold leading-tight text-gray-900 dark:text-white group-hover:text-primary transition-colors mb-1">LG 2-Door Inverter</h3>
                    <div class="mt-4 mb-5">
                        <span class="block text-2xl font-bold text-primary">Rp 3.100.000</span>
                    </div>
                    <div class="mt-auto flex gap-2">
                        <button class="flex-1 rounded-xl bg-primary px-4 py-3 text-sm font-bold text-white transition-all hover:bg-primary/90 hover:shadow-lg hover:shadow-primary/30 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                            Beli Sekarang
                        </button>
                        <button class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white transition-all hover:bg-primary hover:text-white hover:scale-105 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                            <span class="material-symbols-outlined">add_shopping_cart</span>
                        </button>
                    </div>
                </div>
            </a>

            <!-- Product 5 -->
            <a href="{{ route('product.detail', 5) }}" class="group relative flex flex-col rounded-3xl bg-white dark:bg-slate-800 p-4 shadow-lg transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/15 cursor-pointer">
                <div class="relative aspect-square w-full overflow-hidden rounded-2xl bg-gray-100">
                    <img alt="iPad Air" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCLPMa-BEZWLmGFLrbgTRlbx-72IpAVwQf41SWF_PIIShQNEiQ0yfrxw48GbTiYDYwJUV4Ou7lbAqoZAI4JnMsvPpiwGuy9qtRgTIP1X3h38jbm6gqiFZ46WHBjk15ZkzfIjup5FnnffeM6YjZLhn56eIeo5bI21c_mRkcO4dGONZ840-J6tAfxBME7NlXaKGEPNvCMDJVjwiTI5OlJ-PyaqoJ4aOHpFZ-kIQXuJQAUf-9POWE6l6NbbPPs7LUXKLcCDUXI9jUK0Vk"/>
                    <div class="absolute left-3 top-3 flex items-center gap-1 rounded-full bg-sage/90 backdrop-blur-md px-3 py-1.5 text-xs font-bold text-sage-text shadow-sm">
                        <span class="material-symbols-outlined text-[14px]">verified</span>
                        Grade S
                    </div>
                    <button class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-gray-500 shadow-lg backdrop-blur transition-all hover:bg-primary hover:text-white hover:scale-110 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                        <span class="material-symbols-outlined text-[18px]">favorite</span>
                    </button>
                </div>
                <div class="mt-5 flex flex-1 flex-col px-1 pb-2">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wide text-primary">Tablet</span>
                    </div>
                    <h3 class="text-xl font-bold leading-tight text-gray-900 dark:text-white group-hover:text-primary transition-colors mb-1">iPad Air 4th Gen</h3>
                    <div class="mt-4 mb-5">
                        <span class="block text-2xl font-bold text-primary">Rp 7.800.000</span>
                    </div>
                    <div class="mt-auto flex gap-2">
                        <button class="flex-1 rounded-xl bg-primary px-4 py-3 text-sm font-bold text-white transition-all hover:bg-primary/90 hover:shadow-lg hover:shadow-primary/30 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                            Beli Sekarang
                        </button>
                        <button class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white transition-all hover:bg-primary hover:text-white hover:scale-105 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                            <span class="material-symbols-outlined">add_shopping_cart</span>
                        </button>
                    </div>
                </div>
            </a>

            <!-- Product 6 -->
            <a href="{{ route('product.detail', 6) }}" class="group relative flex flex-col rounded-3xl bg-white dark:bg-slate-800 p-4 shadow-lg transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/15 cursor-pointer">
                <div class="relative aspect-square w-full overflow-hidden rounded-2xl bg-gray-100">
                    <img alt="Daikin AC" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDAW9vs0j3eAygRLeNxHub1mDHY_yCelXkktD0duFrET4c4x4T3Yxm01qcs0ysBz8zCTJXX-D8sPSInJOGNg8BKiDAIsHttMWnEKEgoKBKZaBXUvhYrKGL93n8ujdl19cSKmFvCHr6OZuBAzC7vtu8OhgrtTQQPbJ_zHtgPyseekl-IZnw-6khkLrWF4ya_9GN70elk7yL18tk2Haa3GvpDlC2agN-j3H7IgRnX1TAHnW0PjfPxV4LnXCTeF9Al9NCnzvtWKhHwLKg"/>
                    <div class="absolute left-3 top-3 flex items-center gap-1 rounded-full bg-coral/90 backdrop-blur-md px-3 py-1.5 text-xs font-bold text-coral-text shadow-sm">
                        Grade B
                    </div>
                    <button class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-gray-500 shadow-lg backdrop-blur transition-all hover:bg-primary hover:text-white hover:scale-110 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                        <span class="material-symbols-outlined text-[18px]">favorite</span>
                    </button>
                </div>
                <div class="mt-5 flex flex-1 flex-col px-1 pb-2">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wide text-primary">AC</span>
                    </div>
                    <h3 class="text-xl font-bold leading-tight text-gray-900 dark:text-white group-hover:text-primary transition-colors mb-1">Daikin 1PK Standard</h3>
                    <div class="mt-4 mb-5">
                        <div class="flex items-center gap-2">
                            <span class="block text-sm text-gray-400 line-through">Rp 3.500.000</span>
                            <span class="block text-xs font-bold text-coral-text bg-coral/20 px-2 py-0.5 rounded-full">DISKON 40%</span>
                        </div>
                        <span class="block text-2xl font-bold text-primary mt-1">Rp 2.100.000</span>
                    </div>
                    <div class="mt-auto flex gap-2">
                        <button class="flex-1 rounded-xl bg-primary px-4 py-3 text-sm font-bold text-white transition-all hover:bg-primary/90 hover:shadow-lg hover:shadow-primary/30 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                            Beli Sekarang
                        </button>
                        <button class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gray-100 dark:bg-slate-700 text-gray-900 dark:text-white transition-all hover:bg-primary hover:text-white hover:scale-105 cursor-pointer" onclick="event.preventDefault(); event.stopPropagation();">
                            <span class="material-symbols-outlined">add_shopping_cart</span>
                        </button>
                    </div>
                </div>
            </a>
        </div>

        <div class="flex justify-center pb-20">
            <button class="group flex items-center gap-2 rounded-full border border-gray-200 bg-white px-8 py-4 text-base font-bold text-gray-900 shadow-sm transition-all hover:border-primary hover:text-primary hover:shadow-lg dark:border-gray-700 dark:bg-slate-800 dark:text-white dark:hover:border-primary cursor-pointer">
                Muat Lebih Banyak Produk
                <span class="material-symbols-outlined transition-transform group-hover:translate-y-1">expand_more</span>
            </button>
        </div>
    </main>

    <x-slot name="scripts">
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Mobile menu functionality is handled by the navbar component
                console.log('Product page loaded');
            });
        </script>
    </x-slot>
</x-layout>             

       