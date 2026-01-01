<!DOCTYPE html>
<html class="light" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>ProkarElektronik - Servis & Perbaikan Elektronik</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#2563eb",
                        "primary-dark": "#1d4ed8",
                        "accent-blue": "#dbeafe",
                        "accent-orange": "#ffedd5",
                        "background-light": "#f8fafc",
                        "background-dark": "#0f172a",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "1rem",
                        "lg": "1.5rem",
                        "xl": "2rem",
                        "2xl": "2.5rem",
                        "3xl": "3rem",
                        "full": "9999px"
                    },
                    boxShadow: {
                        "soft": "0 10px 40px -10px rgba(0,0,0,0.08)"
                    }
                },
            },
        }
    </script>
</head>

<body
    class="bg-background-light dark:bg-background-dark text-gray-900 dark:text-white font-display overflow-x-hidden selection:bg-primary/20 selection:text-primary">

    <nav class="sticky top-0 z-50 w-full px-4 pt-4 sm:px-6 lg:px-10 flex flex-col items-center">
        <header
            class="relative w-full max-w-7xl bg-white/90 dark:bg-slate-900/90 backdrop-blur-md rounded-[2rem] shadow-soft border border-gray-100 dark:border-white/5 flex items-center justify-between px-5 md:px-8 py-3 transition-all">

            <div class="flex items-center gap-3 shrink-0">
                <div
                    class="flex items-center justify-center size-10 rounded-full bg-primary text-white shadow-md shadow-primary/20">
                    <span class="material-symbols-outlined text-2xl">handyman</span>
                </div>
                <h2 class="text-xl font-extrabold tracking-tight block">Prokar<span
                        class="text-primary">Elektronik</span></h2>
            </div>

            <div class="hidden md:flex items-center gap-6 lg:gap-10 mx-6">
                <a class="text-sm font-bold text-gray-600 dark:text-gray-300 hover:text-primary transition-colors"
                    href="#">Produk</a>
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
                        placeholder="Cari layanan..." type="text">
                </div>
                <button
                    class="flex items-center justify-center size-10 rounded-full bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                </button>
                <a href="{{ route('login') }}"
                    class="bg-primary hover:bg-primary-dark text-white px-5 py-2.5 rounded-full text-sm font-bold transition-all hover:shadow-lg hover:shadow-primary/30">
                    Login
                </a>
            </div>

            <button id="mobile-menu-btn"
                class="md:hidden flex items-center justify-center size-10 rounded-full bg-gray-100 dark:bg-slate-800 text-gray-900 hover:bg-gray-200 transition-colors">
                <span id="menu-icon" class="material-symbols-outlined">menu</span>
            </button>
        </header>

        <div id="mobile-menu"
            class="hidden w-full max-w-7xl mt-2 bg-white dark:bg-slate-900 rounded-[2rem] shadow-xl border border-gray-100 dark:border-gray-800 p-6 flex-col gap-4 overflow-hidden origin-top animate-fade-in-down md:hidden">
            <div class="relative w-full group">
                <span
                    class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary">search</span>
                <input
                    class="w-full bg-gray-100 dark:bg-slate-800 border-none rounded-2xl py-3 pl-12 pr-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none"
                    placeholder="Cari layanan..." type="text">
            </div>

            <div class="flex flex-col gap-2">
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 font-bold text-gray-700 dark:text-gray-200"
                    href="#">
                    Produk
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 font-bold text-gray-700 dark:text-gray-200"
                    href="#">
                    Jual
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 font-bold text-gray-700 dark:text-gray-200"
                    href="#">
                    Servis
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 font-bold text-gray-700 dark:text-gray-200"
                    href="#">
                    Status
                </a>
            </div>

            <hr class="border-gray-100 dark:border-gray-800">

            <div class="flex items-center justify-between gap-4">
                <button
                    class="flex items-center gap-2 px-4 py-3 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 font-bold text-gray-700 dark:text-gray-200 flex-1">
                    Keranjang
                </button>
                <a href="{{ route('login') }}"
                    class="bg-primary text-white px-6 py-3 rounded-xl font-bold flex-1 text-center shadow-lg shadow-primary/20">
                    Login
                </a>
            </div>
        </div>
    </nav>

    <section class="w-full px-4 sm:px-8 lg:px-12 py-8 flex justify-center">
        <div class="w-full max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

                <div
                    class="lg:col-span-8 bg-white dark:bg-slate-800 rounded-3xl overflow-hidden shadow-soft flex flex-col md:flex-row border border-gray-100 dark:border-white/5 relative group">

                    <div
                        class="flex-1 p-8 md:p-12 flex flex-col justify-center relative z-10 bg-white dark:bg-slate-800">
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 dark:bg-blue-900/30 text-primary text-xs font-bold w-fit mb-6">
                            <span class="material-symbols-outlined text-sm">verified</span>
                            Teknisi Sertifikasi Resmi
                        </div>
                        <h1
                            class="text-4xl md:text-5xl font-extrabold leading-[1.15] tracking-tight mb-6 text-gray-900 dark:text-white">
                            Servis Elektronik<br />
                            <span class="text-primary">Profesional & Aman</span>
                        </h1>
                        <p class="text-gray-500 dark:text-gray-400 text-lg mb-8 max-w-md font-medium leading-relaxed">
                            Perbaikan kulkas, mesin cuci, dan TV dengan jaminan sparepart original dan teknisi ahli.
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <button
                                class="bg-primary hover:bg-primary-dark text-white px-8 py-3.5 rounded-full font-bold transition-transform hover:scale-105 shadow-xl shadow-primary/20">
                                Booking Servis
                            </button>
                            <a href="#kontak"
                                class="bg-transparent border-2 border-gray-200 dark:border-gray-700 hover:border-primary text-gray-900 dark:text-white px-8 py-3.5 rounded-full font-bold transition-colors">
                                Kontak Kami
                            </a>
                        </div>
                    </div>

                    <div
                        class="flex-1 relative min-h-[300px] md:min-h-full overflow-hidden bg-slate-100 dark:bg-slate-900">
                        <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=800&q=80"
                            alt="Technician working"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                        <div
                            class="absolute inset-0 bg-gradient-to-t md:bg-gradient-to-l from-white/10 via-transparent to-white/10 dark:to-slate-800/10">
                        </div>

                        <div
                            class="absolute bottom-6 left-6 right-6 bg-white/90 dark:bg-slate-800/90 backdrop-blur p-4 rounded-2xl shadow-xl flex items-center gap-4 border border-white/20">
                            <div
                                class="size-10 rounded-xl bg-green-100 dark:bg-green-900/50 flex items-center justify-center text-green-600">
                                <span class="material-symbols-outlined text-xl">timer</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Respon Cepat</p>
                                <p class="font-bold text-sm text-gray-900 dark:text-white">Teknisi Datang < 2 Jam</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4 flex flex-col md:flex-row lg:flex-col gap-6">
                    <div
                        class="flex-1 bg-primary p-8 rounded-3xl text-white relative overflow-hidden group shadow-soft shadow-primary/20 hover:-translate-y-1 transition-transform duration-300">
                        <div class="relative z-10 flex flex-col h-full justify-between">
                            <div>
                                <div class="bg-white/20 size-12 rounded-full flex items-center justify-center mb-4">
                                    <span class="material-symbols-outlined text-2xl">sell</span>
                                </div>
                                <h3 class="text-4xl font-black mb-1">1.5K+</h3>
                                <p class="font-medium text-white/80 leading-tight">Unit Elektronik<br>Telah Diperbaiki
                                </p>
                            </div>
                            <button
                                class="mt-6 w-full py-2 bg-white/20 hover:bg-white/30 rounded-full text-sm font-bold text-white transition-colors backdrop-blur-sm">
                                Lihat Portofolio
                            </button>
                        </div>
                        <span
                            class="material-symbols-outlined absolute -right-6 -bottom-6 text-[140px] opacity-10 group-hover:rotate-12 transition-transform duration-500">settings</span>
                    </div>

                    <div
                        class="flex-1 bg-accent-orange dark:bg-orange-900/20 p-8 rounded-3xl border border-orange-200 dark:border-orange-500/10 flex flex-col justify-between hover:-translate-y-1 transition-transform duration-300">
                        <div>
                            <span class="material-symbols-outlined text-orange-600 text-4xl mb-4">verified_user</span>
                            <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Garansi 90 Hari</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">Jaminan uang kembali
                                atau servis ulang gratis jika kerusakan yang sama terulang kembali.</p>
                        </div>
                        <div class="mt-6 pt-6 border-t border-orange-200 dark:border-white/10">
                            <a href="#"
                                class="text-orange-700 dark:text-orange-300 font-bold text-sm inline-flex items-center gap-1 hover:gap-3 transition-all">
                                Syarat & Ketentuan <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="w-full px-4 sm:px-8 lg:px-12 py-12 flex justify-center">
        <div class="w-full max-w-7xl flex flex-col gap-10">
            <div class="flex flex-col md:flex-row justify-between items-end gap-4">
                <div class="max-w-2xl">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4 tracking-tight">Layanan Servis Elektronik</h2>
                    <p class="text-gray-500 dark:text-gray-400 text-lg">Perbaikan profesional untuk berbagai peralatan
                        elektronik rumah tangga.</p>
                </div>
                <button class="flex items-center gap-2 font-bold text-primary hover:underline">
                    Lihat Semua Layanan <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div
                    class="group bg-white dark:bg-slate-800 p-8 rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-primary/50 dark:hover:border-primary/50 transition-all duration-300 hover:shadow-lg">
                    <div
                        class="w-14 h-14 rounded-full bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-3xl">kitchen</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Servis Kulkas</h3>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">
                        Perbaikan kompresor, penggantian freon, perbaikan sistem pendingin, dan perawatan rutin kulkas
                        berbagai merk.
                    </p>
                </div>

                <div
                    class="group bg-white dark:bg-slate-800 p-8 rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-primary/50 dark:hover:border-primary/50 transition-all duration-300 hover:shadow-lg">
                    <div
                        class="w-14 h-14 rounded-full bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-3xl">laundry</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Servis Mesin Cuci</h3>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">
                        Perbaikan dinamo, penggantian gearbox, perawatan sistem pengering, dan servis mesin cuci
                        front/top loading.
                    </p>
                </div>

                <div
                    class="group bg-white dark:bg-slate-800 p-8 rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-primary/50 dark:hover:border-primary/50 transition-all duration-300 hover:shadow-lg">
                    <div
                        class="w-14 h-14 rounded-full bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-3xl">tv</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Servis Televisi</h3>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">
                        Perbaikan LCD/LED, penggantian panel, servis power supply, dan perawatan TV berbagai ukuran dan
                        merk.
                    </p>
                </div>

                <div
                    class="md:col-span-3 bg-gradient-to-r from-slate-900 to-slate-800 dark:from-slate-800 dark:to-slate-900 text-white p-8 md:p-10 rounded-2xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="relative z-10 max-w-2xl">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="material-symbols-outlined text-accent-blue text-4xl">verified_user</span>
                            <h3 class="text-2xl font-bold text-accent-blue">Garansi Kami</h3>
                        </div>
                        <p class="text-gray-300 text-lg">Setiap perbaikan dilindungi garansi 3 bulan untuk sparepart
                            dan jaminan 30 hari untuk hasil servis yang optimal.</p>
                    </div>
                    <div class="relative z-10 shrink-0">
                        <button
                            class="h-12 px-8 rounded-full bg-white text-gray-900 font-bold hover:bg-gray-100 transition-colors">
                            Info Garansi
                        </button>
                    </div>
                    <div class="absolute top-0 right-0 w-full h-full opacity-10"
                        style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section
        class="w-full px-4 sm:px-8 lg:px-12 py-16 bg-white dark:bg-slate-900 flex justify-center border-y border-gray-100 dark:border-gray-800">
        <div class="w-full max-w-7xl">
            <h2 class="text-center text-3xl font-extrabold mb-12">Kata <span class="text-primary">Pelanggan</span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gray-50 dark:bg-slate-800 p-8 rounded-3xl hover:bg-gray-100 transition-colors">
                    <div class="text-yellow-400 mb-4 flex gap-1">
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 mb-6 font-medium italic">"Kulkas saya sudah tidak
                        dingin, teknisi datang tepat waktu dan memperbaiki dengan cepat. Hasilnya bagus."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-gray-300 overflow-hidden">
                            <img alt="User" class="object-cover w-full h-full"
                                src="https://images.unsplash.com/photo-1494790108755-2616b612b786?auto=format&fit=crop&w=200&q=80" />
                        </div>
                        <div>
                            <h4 class="font-bold text-sm">Budi Santoso</h4>
                            <p class="text-xs text-gray-500">Servis Kulkas Samsung</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-slate-800 p-8 rounded-3xl hover:bg-gray-100 transition-colors">
                    <div class="text-yellow-400 mb-4 flex gap-1">
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 mb-6 font-medium italic">"Mesin cuci berisik banget,
                        teknisi sangat profesional menjelaskan kerusakannya. Harga juga transparan."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-gray-300 overflow-hidden">
                            <img alt="User" class="object-cover w-full h-full"
                                src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=200&q=80" />
                        </div>
                        <div>
                            <h4 class="font-bold text-sm">Sari Dewi</h4>
                            <p class="text-xs text-gray-500">Servis Mesin Cuci LG</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-slate-800 p-8 rounded-3xl hover:bg-gray-100 transition-colors">
                    <div class="text-yellow-400 mb-4 flex gap-1">
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                        <span class="material-symbols-outlined text-xl fill-current">star</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 mb-6 font-medium italic">"TV LCD saya muncul
                        garis-garis, setelah diservis seperti baru lagi. Pelayanan memuaskan banget."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-gray-300 overflow-hidden">
                            <img alt="User" class="object-cover w-full h-full"
                                src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=200&q=80" />
                        </div>
                        <div>
                            <h4 class="font-bold text-sm">Ahmad Rizki</h4>
                            <p class="text-xs text-gray-500">Servis TV Sony Bravia</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id ='kontak' class="w-full px-4 sm:px-8 lg:px-12 py-12 flex justify-center">
        <div
            class="w-full max-w-7xl bg-white dark:bg-slate-800 rounded-3xl overflow-hidden shadow-soft border border-gray-100 dark:border-gray-700">
            <div class="flex flex-col md:flex-row min-h-[500px]">
                <div class="flex-1 p-8 md:p-12 flex flex-col justify-center">
                    <div class="mb-8">
                        <span
                            class="text-primary font-bold tracking-wider text-xs uppercase mb-2 block bg-primary/10 w-fit px-3 py-1 rounded-full">Hubungi
                            Kami</span>
                        <h2 class="text-3xl font-bold mb-4">Lokasi Workshop</h2>
                        <p class="text-gray-500 dark:text-gray-400">Datang langsung untuk konsultasi atau gunakan
                            layanan antar-jemput perangkat elektronik Anda.</p>
                    </div>
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-primary">location_on</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg">ProkarElektronik</h4>
                                <p class="text-gray-500 dark:text-gray-400 text-sm">Karanggondang, Rt4 Rw2, Mlonggo, Jepara Regency, Central Java 59452</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div
                                class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-primary">schedule</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg">Jam Operasional</h4>
                                <p class="text-gray-500 dark:text-gray-400 text-sm">Senin - Sabtu: 08:00 -
                                    20:00<br />Minggu: 09:00 - 16:00</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div
                                class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-primary">call</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg">Kontak Cepat</h4>
                                <p class="text-gray-500 dark:text-gray-400 text-sm">089504841279<br />info@prokarelektronik.id</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex-1 bg-gray-200 dark:bg-gray-800 relative min-h-[400px] md:h-auto overflow-hidden">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.0545985299964!2d110.71485729999999!3d-6.5147739!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7123e1adf86edb%3A0xc0e7d2d2ad9056d3!2sProkar%20Elektronik!5e0!3m2!1sen!2sid!4v1767284375282!5m2!1sen!2sid"
                        class="absolute inset-0 w-full h-full border-0" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full px-4 sm:px-8 lg:px-12 py-12 pb-24 flex justify-center">
        <div class="w-full max-w-3xl flex flex-col gap-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold mb-2">Pertanyaan Umum</h2>
                <p class="text-gray-500 dark:text-gray-400">Informasi penting tentang layanan servis kami.</p>
            </div>
            <div class="space-y-4">
                <details
                    class="group bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-gray-700 open:ring-2 open:ring-primary/20 overflow-hidden transition-all">
                    <summary
                        class="flex items-center justify-between p-6 cursor-pointer list-none font-bold text-lg select-none">
                        Berapa lama waktu perbaikan?
                        <span
                            class="material-symbols-outlined transition-transform group-open:rotate-180 text-gray-400">expand_more</span>
                    </summary>
                    <div
                        class="px-6 pb-6 text-gray-500 dark:text-gray-400 leading-relaxed border-t border-gray-50 dark:border-gray-700/50 pt-4">
                        Waktu perbaikan bervariasi tergantung tingkat kerusakan. Servis ringan biasanya 2-4 jam,
                        sedangkan kerusakan kompleks bisa 1-3 hari.
                    </div>
                </details>

                <details
                    class="group bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-gray-700 open:ring-2 open:ring-primary/20 overflow-hidden transition-all">
                    <summary
                        class="flex items-center justify-between p-6 cursor-pointer list-none font-bold text-lg select-none">
                        Apakah sparepart original?
                        <span
                            class="material-symbols-outlined transition-transform group-open:rotate-180 text-gray-400">expand_more</span>
                    </summary>
                    <div
                        class="px-6 pb-6 text-gray-500 dark:text-gray-400 leading-relaxed border-t border-gray-50 dark:border-gray-700/50 pt-4">
                        Kami menggunakan sparepart original (OEM) atau sparepart berkualitas tinggi yang setara dengan
                        original, disesuaikan dengan permintaan dan budget pelanggan.
                    </div>
                </details>

                <details
                    class="group bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-gray-700 open:ring-2 open:ring-primary/20 overflow-hidden transition-all">
                    <summary
                        class="flex items-center justify-between p-6 cursor-pointer list-none font-bold text-lg select-none">
                        Apakah ada biaya pengecekan?
                        <span
                            class="material-symbols-outlined transition-transform group-open:rotate-180 text-gray-400">expand_more</span>
                    </summary>
                    <div
                        class="px-6 pb-6 text-gray-500 dark:text-gray-400 leading-relaxed border-t border-gray-50 dark:border-gray-700/50 pt-4">
                        Biaya pengecekan <strong>GRATIS</strong> jika Anda memutuskan untuk melakukan perbaikan di
                        tempat kami. Jika batal servis, dikenakan biaya diagnostik Rp 50.000 untuk pengganti transport
                        teknisi.
                    </div>
                </details>
            </div>
        </div>
    </section>

    <footer
        class="w-full bg-white dark:bg-slate-900 border-t border-gray-100 dark:border-gray-800 py-10 px-4 sm:px-8 lg:px-12 flex justify-center">
        <div class="w-full max-w-7xl flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <div class="flex items-center justify-center size-8 rounded-full bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-lg">handyman</span>
                </div>
                <span class="font-bold text-lg tracking-tight">Prokar<span
                        class="text-primary">Elektronik</span></span>
            </div>
            <div class="flex gap-6 text-sm font-medium text-gray-500">
                <a href="#" class="hover:text-primary">Privacy Policy</a>
                <a href="#" class="hover:text-primary">Terms of Service</a>
                <a href="#" class="hover:text-primary">Contact</a>
            </div>
            <div class="text-sm text-gray-400 text-center md:text-right">
                © 2023 ProkarElektronik. All rights reserved.
            </div>
        </div>
    </footer>
    <script>
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');

        mobileMenuBtn.addEventListener('click', () => {
            // Toggle class 'hidden' pada menu container
            mobileMenu.classList.toggle('hidden');

            // Ganti icon antara 'menu' dan 'close'
            if (mobileMenu.classList.contains('hidden')) {
                menuIcon.textContent = 'menu';
                mobileMenuBtn.classList.remove('bg-gray-200');
            } else {
                menuIcon.textContent = 'close';
                mobileMenuBtn.classList.add('bg-gray-200'); // Efek tombol aktif
            }
        });
    </script>
</body>

</html>
