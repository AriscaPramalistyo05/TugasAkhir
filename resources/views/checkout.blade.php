<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Checkout</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#3030e8",
                        "primary-light": "#6366f1",
                        "background-light": "#f6f6f8",
                        "background-dark": "#111121",
                        "card-light": "#FFFFFF",
                        "card-dark": "#1e1e2d",
                        "text-main": "#111118",
                        "text-muted": "#636388",
                        "border-light": "#f0f0f4",
                        "border-dark": "#2a2a3c",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.75rem",
                        "lg": "1.25rem",
                        "xl": "1.75rem",
                        "full": "9999px",
                        "bento": "1.5rem"
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .address-radio:checked + .address-card {
            border-color: #3030e8;
            background-color: rgba(48, 48, 232, 0.05);
            box-shadow: 0 0 0 1px #3030e8;
        }
        .address-radio:checked + .address-card .radio-icon {
            color: #3030e8;
        }
        .shipping-radio:checked + .shipping-card {
            border-color: #3030e8;
            background-color: rgba(48, 48, 232, 0.05);
            box-shadow: 0 0 0 1px #3030e8;
        }
        .shipping-radio:checked + .shipping-card .shipping-radio-icon {
            color: #3030e8;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-text-main dark:text-white antialiased min-h-screen">
    
    <!-- Navigation Bar -->
    <nav class="sticky top-0 z-50 w-full px-4 pt-4 sm:px-6 lg:px-10 flex flex-col items-center bg-white/90 dark:bg-background-dark/90 backdrop-blur-md">
        <header class="relative w-full max-w-7xl bg-white/90 dark:bg-slate-900/90 backdrop-blur-md rounded-[2rem] border border-gray-100 dark:border-white/5 flex items-center justify-between px-5 md:px-8 py-3 transition-all">
            <div class="flex items-center gap-3 shrink-0">
                <div class="flex items-center justify-center size-10 rounded-full bg-primary text-white shadow-md shadow-primary/20">
                    <span class="material-symbols-outlined text-2xl">handyman</span>
                </div>
                <h2 class="text-xl font-extrabold tracking-tight block">Prokar<span class="text-primary">Elektronik</span></h2>
            </div>

            <div class="hidden md:flex items-center gap-3 max-w-xl justify-end flex-1">
                <div class="relative flex-1 group max-w-[280px]">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors text-[20px]">search</span>
                    <input class="w-full bg-gray-100 dark:bg-slate-800 border-none rounded-full py-2.5 pl-10 pr-4 text-sm focus:ring-2 focus:ring-primary/20 transition-all outline-none placeholder:text-gray-400" placeholder="Cari layanan..." type="text">
                </div>
                <button class="flex items-center justify-center size-10 rounded-full bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 transition-colors cursor-pointer relative">
                    <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                    <span class="absolute top-1 right-1 h-2 w-2 rounded-full bg-red-500"></span>
                </button>
                
                <div class="relative">
                    <button class="flex items-center gap-2 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 px-3 py-2 rounded-full text-sm font-medium transition-colors cursor-pointer">
                        <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg">person</span>
                        </div>
                        <span class="text-gray-900 dark:text-white">Guest User</span>
                    </button>
                </div>
            </div>

            <button id="mobile-menu-btn" class="md:hidden flex items-center justify-center size-10 rounded-full bg-gray-100 dark:bg-slate-800 text-gray-900 hover:bg-gray-200 transition-colors cursor-pointer">
                <span id="menu-icon" class="material-symbols-outlined">menu</span>
            </button>
        </header>
    </nav>

    <main class="flex-1 w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-20 py-8">
        <div class="mb-8">
            <div class="flex flex-wrap gap-2 mb-4 text-sm">
                <a class="text-text-muted dark:text-gray-400 font-medium hover:text-primary transition-colors cursor-pointer" href="#">Cart</a>
                <span class="text-text-muted dark:text-gray-400 font-medium">/</span>
                <span class="text-primary font-bold">Information</span>
                <span class="text-text-muted dark:text-gray-400 font-medium">/</span>
                <span class="text-text-muted dark:text-gray-400 font-medium">Shipping</span>
                <span class="text-text-muted dark:text-gray-400 font-medium">/</span>
                <span class="text-text-muted dark:text-gray-400 font-medium">Payment</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-[#111118] dark:text-white mb-2">Secure Checkout</h1>
            <p class="text-text-muted dark:text-gray-400 text-base">Complete your purchase for refurbished tech & repairs.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
            <!-- Left Column -->
            <div class="lg:col-span-7 flex flex-col gap-6">
                <!-- Alamat Pengiriman -->
                <section class="bg-white dark:bg-[#1e1e2d] rounded-3xl p-6 shadow-lg">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-primary/10 text-primary">
                            <span class="material-symbols-outlined text-xl">add_location_alt</span>
                        </div>
                        <h2 class="text-xl font-bold text-[#111118] dark:text-white">Alamat Pengiriman</h2>
                    </div>

                    <div class="flex mb-6 bg-gray-100 dark:bg-[#2a2a3c] rounded-xl p-1">
                        <button id="savedAddressTab" class="flex-1 py-3 text-sm font-medium text-text-muted dark:text-gray-400 hover:text-text-main dark:hover:text-white transition-all flex items-center justify-center gap-2 rounded-lg">
                            <span class="material-symbols-outlined text-lg">bookmark</span>
                            Gunakan Alamat Tersimpan
                        </button>
                        <button id="newAddressTab" class="flex-1 py-3 text-sm font-bold text-primary bg-white dark:bg-[#1e1e2d] rounded-lg transition-all flex items-center justify-center gap-2 shadow-sm">
                            <span class="material-symbols-outlined text-lg">add_location_alt</span>
                            Tambah Alamat Baru
                        </button>
                    </div>

                    <!-- Alamat Tersimpan -->
                    <div id="savedAddressContent" class="space-y-4 hidden">
                        <div class="space-y-4">
                            <!-- Alamat 1 -->
                            <label class="relative block cursor-pointer">
                                <input type="radio" name="savedAddress" class="address-radio sr-only" value="address1" checked/>
                                <div class="address-card p-5 border-2 border-transparent bg-gray-50 dark:bg-[#2a2a3c] rounded-2xl hover:border-primary/30 transition-all">
                                    <div class="flex items-start gap-4">
                                        <span class="radio-icon material-symbols-outlined text-2xl text-gray-300 mt-0.5">radio_button_unchecked</span>
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <span class="font-bold text-[#111118] dark:text-white">Rumah (Utama)</span>
                                                <span class="px-2 py-1 text-xs font-bold text-white bg-primary rounded-full">Default</span>
                                            </div>
                                            <p class="text-sm font-medium text-[#111118] dark:text-white">Budi Santoso</p>
                                            <p class="text-sm text-text-muted mt-1">Jl. Panglima Polim No. 45, Kebayoran Baru, Jakarta Selatan, 12160</p>
                                            <p class="text-sm text-text-muted mt-1">+62 812-3456-7890</p>
                                        </div>
                                        <button class="text-sm font-medium text-primary hover:text-primary-dark cursor-pointer">Edit</button>
                                    </div>
                                </div>
                            </label>

                            <!-- Alamat 2 -->
                            <label class="relative block cursor-pointer">
                                <input type="radio" name="savedAddress" class="address-radio sr-only" value="address2"/>
                                <div class="address-card p-5 border-2 border-transparent bg-gray-50 dark:bg-[#2a2a3c] rounded-2xl hover:border-primary/30 transition-all">
                                    <div class="flex items-start gap-4">
                                        <span class="radio-icon material-symbols-outlined text-2xl text-gray-300 mt-0.5">radio_button_unchecked</span>
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <span class="font-bold text-[#111118] dark:text-white">Kantor</span>
                                            </div>
                                            <p class="text-sm font-medium text-[#111118] dark:text-white">Budi Santoso</p>
                                            <p class="text-sm text-text-muted mt-1">Menara Karya Lt. 20, Jl. HR Rasuna Said Blok X-5, Kuningan, Jakarta Selatan, 12950</p>
                                            <p class="text-sm text-text-muted mt-1">+62 812-3456-7890</p>
                                        </div>
                                        <button class="text-sm font-medium text-primary hover:text-primary-dark cursor-pointer">Edit</button>
                                    </div>
                                </div>
                            </label>

                            <!-- Alamat 3 -->
                            <label class="relative block cursor-pointer">
                                <input type="radio" name="savedAddress" class="address-radio sr-only" value="address3"/>
                                <div class="address-card p-5 border-2 border-transparent bg-gray-50 dark:bg-[#2a2a3c] rounded-2xl hover:border-primary/30 transition-all">
                                    <div class="flex items-start gap-4">
                                        <span class="radio-icon material-symbols-outlined text-2xl text-gray-300 mt-0.5">radio_button_unchecked</span>
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <span class="font-bold text-[#111118] dark:text-white">Apartemen</span>
                                            </div>
                                            <p class="text-sm font-medium text-[#111118] dark:text-white">Budi Santoso</p>
                                            <p class="text-sm text-text-muted mt-1">Apartemen Taman Anggrek, Lt. 15, Jl. Letjen S. Parman, Jakarta Barat, 11470</p>
                                            <p class="text-sm text-text-muted mt-1">+62 812-3456-7890</p>
                                        </div>
                                        <button class="text-sm font-medium text-primary hover:text-primary-dark cursor-pointer">Edit</button>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Tambah Alamat Baru -->
                    <div id="newAddressContent" class="space-y-6">
                        <form class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-[#111118] dark:text-white mb-2" for="fullName">Nama Lengkap</label>
                                    <input class="w-full p-3.5 bg-gray-50 dark:bg-[#2a2a3c] border border-gray-200 dark:border-gray-700 rounded-xl text-[#111118] dark:text-white focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none" id="fullName" placeholder="Budi Santoso" type="text"/>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#111118] dark:text-white mb-2" for="phone">Nomor Telepon</label>
                                    <input class="w-full p-3.5 bg-gray-50 dark:bg-[#2a2a3c] border border-gray-200 dark:border-gray-700 rounded-xl text-[#111118] dark:text-white focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none" id="phone" placeholder="+62 812-3456-7890" type="tel"/>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-[#111118] dark:text-white mb-2" for="addressLine1">Alamat Lengkap</label>
                                <input class="w-full p-3.5 bg-gray-50 dark:bg-[#2a2a3c] border border-gray-200 dark:border-gray-700 rounded-xl text-[#111118] dark:text-white focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none" id="addressLine1" placeholder="Jl. Panglima Polim No. 45" type="text"/>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-[#111118] dark:text-white mb-2" for="province">Provinsi</label>
                                    <select class="w-full p-3.5 bg-gray-50 dark:bg-[#2a2a3c] border border-gray-200 dark:border-gray-700 rounded-xl text-[#111118] dark:text-white focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none" id="province">
                                        <option value="">Pilih Provinsi</option>
                                        <option>DKI Jakarta</option>
                                        <option>Jawa Barat</option>
                                        <option>Jawa Tengah</option>
                                        <option>Jawa Timur</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#111118] dark:text-white mb-2" for="city">Kota/Kabupaten</label>
                                    <select class="w-full p-3.5 bg-gray-50 dark:bg-[#2a2a3c] border border-gray-200 dark:border-gray-700 rounded-xl text-[#111118] dark:text-white focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none" id="city">
                                        <option value="">Pilih Kota/Kabupaten</option>
                                        <option>Jakarta Selatan</option>
                                        <option>Jakarta Pusat</option>
                                        <option>Jakarta Barat</option>
                                        <option>Jakarta Timur</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-[#111118] dark:text-white mb-2" for="district">Kecamatan</label>
                                    <input class="w-full p-3.5 bg-gray-50 dark:bg-[#2a2a3c] border border-gray-200 dark:border-gray-700 rounded-xl text-[#111118] dark:text-white focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none" id="district" placeholder="Kebayoran Baru" type="text"/>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#111118] dark:text-white mb-2" for="postalCode">Kode Pos</label>
                                    <input class="w-full p-3.5 bg-gray-50 dark:bg-[#2a2a3c] border border-gray-200 dark:border-gray-700 rounded-xl text-[#111118] dark:text-white focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none" id="postalCode" placeholder="12160" type="text"/>
                                </div>
                            </div>

                            <div class="flex items-center pt-2">
                                <input class="w-4 h-4 text-primary bg-gray-50 dark:bg-[#2a2a3c] border-gray-300 dark:border-gray-600 rounded focus:ring-primary" id="setDefault" type="checkbox"/>
                                <label class="ml-3 text-sm font-medium text-[#111118] dark:text-white cursor-pointer" for="setDefault">Jadikan sebagai alamat utama</label>
                            </div>

                            <button class="w-full md:w-auto px-8 py-3.5 bg-primary hover:bg-primary/90 text-white rounded-xl font-bold text-base transition-all hover:shadow-lg hover:shadow-primary/30 cursor-pointer" type="button">
                                Simpan Alamat
                            </button>
                        </form>
                    </div>
                </section>

                <!-- Ekspedisi Pengiriman (Perbaikan) -->
                <section class="bg-white dark:bg-[#1e1e2d] rounded-3xl p-6 shadow-lg">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-primary/10 text-primary">
                            <span class="material-symbols-outlined text-xl">local_shipping</span>
                        </div>
                        <h2 class="text-xl font-bold text-[#111118] dark:text-white">Ekspedisi Pengiriman</h2>
                    </div>

                    <div class="space-y-4">
                        <!-- JNT Reg -->
                        <label class="relative block cursor-pointer">
                            <input type="radio" name="shipping_carrier" class="shipping-radio sr-only" value="jnt" checked/>
                            <div class="shipping-card p-5 border-2 border-gray-200 dark:border-[#2a2a3c] rounded-2xl bg-white dark:bg-[#1e1e2d] hover:border-primary/50 transition-all">
                                <div class="flex items-start gap-4">
                                    <span class="shipping-radio-icon material-symbols-outlined text-2xl text-gray-300 mt-0.5">radio_button_unchecked</span>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h3 class="font-bold text-[#111118] dark:text-white text-lg">JNT Regular</h3>
                                                <p class="text-sm text-text-muted mt-2">Estimasi: 2-3 hari kerja</p>
                                            </div>
                                            <span class="font-bold text-[#111118] dark:text-white text-lg">Rp 25.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- JNE Reg -->
                        <label class="relative block cursor-pointer">
                            <input type="radio" name="shipping_carrier" class="shipping-radio sr-only" value="jne"/>
                            <div class="shipping-card p-5 border-2 border-gray-200 dark:border-[#2a2a3c] rounded-2xl bg-white dark:bg-[#1e1e2d] hover:border-primary/50 transition-all">
                                <div class="flex items-start gap-4">
                                    <span class="shipping-radio-icon material-symbols-outlined text-2xl text-gray-300 mt-0.5">radio_button_unchecked</span>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h3 class="font-bold text-[#111118] dark:text-white text-lg">JNE Regular</h3>
                                                <p class="text-sm text-text-muted mt-2">Estimasi: 2-3 hari kerja</p>
                                            </div>
                                            <span class="font-bold text-[#111118] dark:text-white text-lg">Rp 27.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Lion Parcel -->
                        <label class="relative block cursor-pointer">
                            <input type="radio" name="shipping_carrier" class="shipping-radio sr-only" value="lion"/>
                            <div class="shipping-card p-5 border-2 border-gray-200 dark:border-[#2a2a3c] rounded-2xl bg-white dark:bg-[#1e1e2d] hover:border-primary/50 transition-all">
                                <div class="flex items-start gap-4">
                                    <span class="shipping-radio-icon material-symbols-outlined text-2xl text-gray-300 mt-0.5">radio_button_unchecked</span>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h3 class="font-bold text-[#111118] dark:text-white text-lg">Lion Parcel</h3>
                                                <p class="text-sm text-text-muted mt-2">Estimasi: 3-4 hari kerja</p>
                                            </div>
                                            <span class="font-bold text-[#111118] dark:text-white text-lg">Rp 22.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Ninja Express -->
                        <label class="relative block cursor-pointer">
                            <input type="radio" name="shipping_carrier" class="shipping-radio sr-only" value="ninja"/>
                            <div class="shipping-card p-5 border-2 border-gray-200 dark:border-[#2a2a3c] rounded-2xl bg-white dark:bg-[#1e1e2d] hover:border-primary/50 transition-all">
                                <div class="flex items-start gap-4">
                                    <span class="shipping-radio-icon material-symbols-outlined text-2xl text-gray-300 mt-0.5">radio_button_unchecked</span>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h3 class="font-bold text-[#111118] dark:text-white text-lg">Ninja Express</h3>
                                                <p class="text-sm text-text-muted mt-2">Estimasi: 1-2 hari kerja</p>
                                            </div>
                                            <span class="font-bold text-[#111118] dark:text-white text-lg">Rp 30.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </section>
            </div>

            <!-- Right Column - Ringkasan Pesanan -->
            <div class="lg:col-span-5">
                <div class="sticky top-6">
                    <div class="bg-white dark:bg-[#1e1e2d] rounded-3xl p-6 shadow-lg">
                        <h2 class="text-xl font-bold text-[#111118] dark:text-white mb-6">Ringkasan Pesanan</h2>
                        
                        <div class="space-y-6">
                            <!-- Item 1 -->
                            <div class="flex gap-4 items-start">
                                <div class="w-20 h-20 shrink-0 bg-gray-100 dark:bg-[#2a2a3c] rounded-2xl overflow-hidden">
                                    <img alt="iPhone 11" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA5DEf0T07isyMIYS0JihTNve7eXZQjyNeVgG8-BDzAhVAp__o5s-lYVcwmMVJDmkQM3ClVhnmF9COO_z4jSTZ7xkqGcfTDdXdTWUZ0QGorR75J9ZFotPfezAVxbUrNCRHFse1CXr_tJ7QWTE0GvTDlDtXomDSFXTrL17LOAtayFCL8ty2r-NRDvMjdOQW_JvIB8ZF3lnkqsEAX_NZQc2dGcb03P0DfcmI5y99cG1Pqr70_eYvDijKOu8C_xyZkpPD1TTzGra0rAJM"/>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-[#111118] dark:text-white">iPhone 11 (Refurbished)</h3>
                                    <p class="text-sm text-text-muted mt-1">64GB • Good Condition</p>
                                    <div class="flex justify-between items-center mt-2">
                                        <div class="flex items-center gap-2">
                                           <p>qty : </p>
                                            <span class="font-medium">1</span>
                                            
                                        </div>
                                        <span class="font-bold text-lg text-[#111118] dark:text-white">Rp 4.500.000</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 2 -->
                            <div class="flex gap-4 items-start">
                                <div class="w-20 h-20 shrink-0 bg-gray-100 dark:bg-[#2a2a3c] rounded-2xl flex items-center justify-center">
                                    <span class="material-symbols-outlined text-3xl text-text-muted">build_circle</span>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-[#111118] dark:text-white">Screen Repair Service</h3>
                                    <p class="text-sm text-text-muted mt-1">iPhone X • OLED Panel</p>
                                    <div class="flex justify-between items-center mt-2">
                                        <div class="flex items-center gap-2">
                                            <p>qty : </p>
                                            <span class="font-medium">1</span>
                                            
                                        </div>
                                        <span class="font-bold text-lg text-[#111118] dark:text-white">Rp 750.000</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="h-px w-full bg-gray-200 dark:bg-[#2a2a3c] my-6"></div>

                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-text-muted">Subtotal</span>
                                <span class="font-bold text-[#111118] dark:text-white">Rp 5.250.000</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-text-muted">Ongkos Kirim</span>
                                <span class="font-bold text-[#111118] dark:text-white" id="shipping-cost">Rp 25.000</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-text-muted">Biaya Aplikasi</span>
                                <span class="font-bold text-[#111118] dark:text-white">Rp 5.000</span>
                            </div>
                        </div>

                        <div class="h-px w-full bg-gray-200 dark:bg-[#2a2a3c] my-6"></div>

                        <div class="flex justify-between items-center mb-8">
                            <span class="text-lg font-medium text-[#111118] dark:text-white">Total</span>
                            <span class="text-3xl font-extrabold text-primary" id="total-cost">Rp 5.275.000</span>
                        </div>

                        <button class="w-full h-14 bg-primary hover:bg-primary/90 text-white rounded-xl font-bold text-lg flex items-center justify-center gap-3 transition-all hover:shadow-xl hover:shadow-primary/30 active:scale-[0.98] cursor-pointer"
                            onclick="alert('Pembayaran berhasil! Terima kasih telah berbelanja.')">
                            Bayar Sekarang
                            <span class="material-symbols-outlined text-xl">arrow_forward</span>
                        </button>

                        <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-[#2a2a3c]">
                            <span class="material-symbols-outlined text-green-500">verified</span>
                            <p class="text-sm text-text-muted">Pembayaran aman dan terenkripsi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-[#f0f0f4] py-8 dark:bg-[#1e1e2d] dark:border-gray-800 mt-12">
        <div class="mx-auto max-w-[1440px] px-6 text-center md:px-20">
            <p class="text-sm text-text-muted">© 2024 ReTech. Quality Renewed.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab switching untuk alamat
            const savedAddressTab = document.getElementById('savedAddressTab');
            const newAddressTab = document.getElementById('newAddressTab');
            const savedAddressContent = document.getElementById('savedAddressContent');
            const newAddressContent = document.getElementById('newAddressContent');

            // Fungsi untuk switch tab
            function switchToSavedAddress() {
                savedAddressTab.classList.add('bg-white', 'dark:bg-[#1e1e2d]', 'text-primary', 'shadow-sm');
                savedAddressTab.classList.remove('text-text-muted', 'dark:text-gray-400');
                newAddressTab.classList.add('text-text-muted', 'dark:text-gray-400');
                newAddressTab.classList.remove('bg-white', 'dark:bg-[#1e1e2d]', 'text-primary', 'shadow-sm');
                
                savedAddressContent.classList.remove('hidden');
                newAddressContent.classList.add('hidden');
            }

            function switchToNewAddress() {
                newAddressTab.classList.add('bg-white', 'dark:bg-[#1e1e2d]', 'text-primary', 'shadow-sm');
                newAddressTab.classList.remove('text-text-muted', 'dark:text-gray-400');
                savedAddressTab.classList.add('text-text-muted', 'dark:text-gray-400');
                savedAddressTab.classList.remove('bg-white', 'dark:bg-[#1e1e2d]', 'text-primary', 'shadow-sm');
                
                newAddressContent.classList.remove('hidden');
                savedAddressContent.classList.add('hidden');
            }

            // Event listeners untuk tab
            savedAddressTab.addEventListener('click', switchToSavedAddress);
            newAddressTab.addEventListener('click', switchToNewAddress);

            // Set default ke alamat baru
            switchToNewAddress();

            // Update alamat radio icons
            const addressRadios = document.querySelectorAll('.address-radio');
            addressRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    // Update semua radio icons
                    document.querySelectorAll('.radio-icon').forEach(icon => {
                        icon.textContent = 'radio_button_unchecked';
                        icon.style.color = '#d1d5db';
                    });
                    
                    // Update selected radio icon
                    const selectedIcon = this.closest('label').querySelector('.radio-icon');
                    selectedIcon.textContent = 'radio_button_checked';
                    selectedIcon.style.color = '#3030e8';
                });
            });

            // Update shipping radio icons
            const shippingRadios = document.querySelectorAll('.shipping-radio');
            shippingRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    // Update semua shipping radio icons
                    document.querySelectorAll('.shipping-radio-icon').forEach(icon => {
                        icon.textContent = 'radio_button_unchecked';
                        icon.style.color = '#d1d5db';
                    });
                    
                    // Update selected shipping radio icon
                    const selectedIcon = this.closest('label').querySelector('.shipping-radio-icon');
                    selectedIcon.textContent = 'radio_button_checked';
                    selectedIcon.style.color = '#3030e8';
                });
            });

            // Set default address radio
            const defaultAddressRadio = document.querySelector('.address-radio[checked]');
            if (defaultAddressRadio) {
                const defaultIcon = defaultAddressRadio.closest('label').querySelector('.radio-icon');
                defaultIcon.textContent = 'radio_button_checked';
                defaultIcon.style.color = '#3030e8';
            }

            // Set default shipping radio
            const defaultShippingRadio = document.querySelector('.shipping-radio[checked]');
            if (defaultShippingRadio) {
                const defaultShippingIcon = defaultShippingRadio.closest('label').querySelector('.shipping-radio-icon');
                defaultShippingIcon.textContent = 'radio_button_checked';
                defaultShippingIcon.style.color = '#3030e8';
            }

            // Update shipping cost dan total
            const shippingCostElement = document.getElementById('shipping-cost');
            const totalCostElement = document.getElementById('total-cost');

            shippingRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    const price = this.value === 'jnt' ? 25000 :
                                 this.value === 'jne' ? 27000 :
                                 this.value === 'lion' ? 22000 : 30000;
                    
                    shippingCostElement.textContent = `Rp ${price.toLocaleString('id-ID')}`;
                    
                    // Update total
                    const subtotal = 5250000;
                    const adminFee = 5000;
                    const total = subtotal + price + adminFee;
                    totalCostElement.textContent = `Rp ${total.toLocaleString('id-ID')}`;
                });
            });

            // Mobile menu toggle
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenuIcon = document.getElementById('menu-icon');
            
            mobileMenuBtn.addEventListener('click', function() {
                // Simple mobile menu toggle
                mobileMenuIcon.textContent = mobileMenuIcon.textContent === 'menu' ? 'close' : 'menu';
            });

            // Quantity adjustment
            const quantityButtons = document.querySelectorAll('button:has(.material-symbols-outlined:contains("add")), button:has(.material-symbols-outlined:contains("remove"))');
            quantityButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const isAdd = this.querySelector('.material-symbols-outlined').textContent === 'add';
                    const quantitySpan = this.parentElement.querySelector('span:not(.material-symbols-outlined)');
                    let quantity = parseInt(quantitySpan.textContent);
                    
                    if (isAdd) {
                        quantity++;
                    } else if (quantity > 1) {
                        quantity--;
                    }
                    
                    quantitySpan.textContent = quantity;
                });
            });
        });
    </script>
</body>
</html>