<x-layout>
    <x-slot name="title">ProkarElektronik - Servis & Perbaikan Elektronik</x-slot>

    <main class="flex-1 w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-12 py-8">
        <!-- Hero Section -->
        <section class="w-full py-8 flex justify-center">
            <div class="w-full max-w-7xl">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 h-auto md:h-[500px]">
                    <!-- Main Hero Card -->
                    <div
                        class="md:col-span-8 bg-white dark:bg-slate-800 rounded-2xl p-6 md:p-8 relative overflow-hidden shadow-soft group hover:shadow-lg transition-all duration-300 flex flex-col justify-center">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent -z-10">
                        </div>

                        <!-- Simple Hero Content - No Decorative Image -->
                        <div class="flex flex-col gap-6 max-w-xl">
                            <div
                                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-accent-blue text-blue-800 dark:text-blue-300 text-xs font-bold w-fit">
                                <span class="material-symbols-outlined text-sm">verified</span>
                                Layanan Profesional
                            </div>
                            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-[1.1] tracking-tight">
                                Servis Elektronik<br />
                                <span class="text-primary">Profesional & Terpercaya</span>
                            </h1>
                            <p
                                class="text-base sm:text-lg text-gray-600 dark:text-gray-300 font-medium leading-relaxed">
                                Perbaikan kulkas, mesin cuci, dan televisi oleh teknisi berpengalaman
                                <span class="block mt-2">Garansi sparepart dan jaminan kepuasan pelanggan.</span>
                            </p>
                            <div class="flex flex-wrap gap-3 sm:gap-4 mt-2">
                                <button
                                    class="h-12 px-6 sm:px-8 rounded-full bg-primary hover:bg-primary-dark text-white font-bold text-sm sm:text-base transition-transform hover:scale-105 shadow-lg shadow-primary/25">
                                    Booking Servis
                                </button>
                                <button
                                    class="h-12 px-6 sm:px-8 rounded-full border-2 border-gray-200 dark:border-gray-700 hover:border-primary text-gray-900 dark:text-white font-bold text-sm sm:text-base transition-colors bg-transparent">
                                    Lihat Harga
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Side Column Bento -->
                    <div class="md:col-span-4 flex flex-col gap-6 h-full">
                        <!-- Stat Card -->
                        <div
                            class="flex-1 bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl p-6 md:p-8 relative overflow-hidden shadow-soft shadow-blue-500/20 hover:-translate-y-1 transition-transform duration-300">
                            <div class="relative z-10 flex flex-col h-full justify-between">
                                <div>
                                    <div
                                        class="bg-white/20 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                                        <span class="material-symbols-outlined text-3xl">sell</span>
                                    </div>
                                    <span class="text-4xl font-black mb-2">1.5K+</span>
                                    <p class="text-white/80 font-medium">Produk Elektronik Terjual</p>
                                    <p class="text-white/60 text-sm mt-2">Kulkas, Mesin Cuci, TV, AC & lainnya</p>
                                </div>
                                <button
                                    class="mt-4 w-full h-10 bg-white/20 hover:bg-white/30 rounded-full text-sm font-bold text-white transition-colors">
                                    Lihat Produk
                                </button>
                            </div>
                            <div
                                class="absolute top-0 left-0 w-full h-full bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10">
                            </div>
                        </div>

                        <!-- Repair Card -->
                        <div
                            class="flex-1 bg-accent-orange/30 dark:bg-orange-900/20 rounded-2xl p-6 md:p-8 relative overflow-hidden shadow-soft hover:-translate-y-1 transition-transform duration-300 group">
                            <div class="relative z-10 flex flex-col h-full justify-between">
                                <div>
                                    <div
                                        class="bg-white dark:bg-white/10 w-12 h-12 rounded-full flex items-center justify-center mb-4 shadow-sm">
                                        <span
                                            class="material-symbols-outlined text-orange-500 text-2xl">build_circle</span>
                                    </div>
                                    <h3 class="text-2xl font-bold mb-2">Servis Kilat</h3>
                                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">Perbaikan cepat
                                        dengan
                                        teknisi berpengalaman. Garansi 3 bulan.</p>
                                </div>
                                <button
                                    class="mt-4 w-full h-10 bg-white dark:bg-white/10 hover:bg-orange-50 dark:hover:bg-white/20 rounded-full text-sm font-bold text-orange-600 dark:text-orange-200 transition-colors">
                                    Booking Repair
                                </button>
                            </div>
                            <div
                                class="absolute -right-8 -bottom-8 opacity-20 group-hover:opacity-30 transition-opacity">
                                <span class="material-symbols-outlined text-[150px]">settings</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section - TAMBAH JARAK ATAS -->
        <section class="w-full px-4 sm:px-6 lg:px-8 py-12 pt-20 flex justify-center">
            <div class="w-full max-w-6xl flex flex-col gap-10">
                <div class="flex flex-col md:flex-row justify-between items-end gap-4">
                    <div class="max-w-2xl">
                        <h2 class="text-3xl md:text-4xl font-bold mb-4 tracking-tight">Layanan Servis Elektronik</h2>
                        <p class="text-gray-500 dark:text-gray-400 text-lg">Perbaikan profesional untuk berbagai
                            peralatan
                            elektronik rumah tangga.</p>
                    </div>
                    <!-- tombol next dan previous -->
                    <div class="hidden md:flex items-center gap-3">
                        <button id="servicesPrev"
                            class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 hover:bg-primary hover:text-white transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-gray-100 disabled:hover:text-current">
                            <span class="material-symbols-outlined text-lg">chevron_left</span>
                        </button>
                        <button id="servicesNext"
                            class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 hover:bg-primary hover:text-white transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-gray-100 disabled:hover:text-current">
                            <span class="material-symbols-outlined text-lg">chevron_right</span>
                        </button>
                    </div>
                </div>
                <!-- services carousel -->
                <div class="relative">
                    <div class="overflow-hidden">
                        <div id="servicesCarousel"
                            class="flex transition-transform duration-500 ease-in-out gap-4 md:gap-6 px-4 md:px-0">
                            <!-- Service 1 -->
                            <div
                                class="flex-none w-[calc(100vw-3rem)] md:w-[calc(33.333%-1rem)] group bg-white dark:bg-slate-800 p-6 md:p-8 rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-primary/50 dark:hover:border-primary/50 transition-all duration-300 hover:shadow-lg min-h-[200px] md:min-h-0">
                                <div
                                    class="w-12 h-12 md:w-14 md:h-14 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mb-4 md:mb-6 group-hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-2xl md:text-3xl">kitchen</span>
                                </div>
                                <h3 class="text-lg md:text-xl font-bold mb-2 md:mb-3">Servis Kulkas</h3>
                                <p class="text-gray-500 dark:text-gray-400 leading-relaxed text-sm md:text-base">
                                    Perbaikan kompresor, penggantian freon, perbaikan sistem pendingin, dan perawatan
                                    rutin kulkas berbagai merk.
                                </p>
                            </div>

                            <!-- Service 2 -->
                            <div
                                class="flex-none w-[calc(100vw-3rem)] md:w-[calc(33.333%-1rem)] group bg-white dark:bg-slate-800 p-6 md:p-8 rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-primary/50 dark:hover:border-primary/50 transition-all duration-300 hover:shadow-lg min-h-[200px] md:min-h-0">
                                <div
                                    class="w-12 h-12 md:w-14 md:h-14 rounded-full bg-green-100 text-green-600 flex items-center justify-center mb-4 md:mb-6 group-hover:scale-110 transition-transform">
                                    <span
                                        class="material-symbols-outlined text-2xl md:text-3xl">local_laundry_service</span>
                                </div>
                                <h3 class="text-lg md:text-xl font-bold mb-2 md:mb-3">Servis Mesin Cuci</h3>
                                <p class="text-gray-500 dark:text-gray-400 leading-relaxed text-sm md:text-base">
                                    Perbaikan dinamo, penggantian gearbox, perawatan sistem pengering, dan servis mesin
                                    cuci front/top loading.
                                </p>
                            </div>

                            <!-- Service 3 -->
                            <div
                                class="flex-none w-[calc(100vw-3rem)] md:w-[calc(33.333%-1rem)] group bg-white dark:bg-slate-800 p-6 md:p-8 rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-primary/50 dark:hover:border-primary/50 transition-all duration-300 hover:shadow-lg min-h-[200px] md:min-h-0">
                                <div
                                    class="w-12 h-12 md:w-14 md:h-14 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center mb-4 md:mb-6 group-hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-2xl md:text-3xl">tv</span>
                                </div>
                                <h3 class="text-lg md:text-xl font-bold mb-2 md:mb-3">Servis Televisi</h3>
                                <p class="text-gray-500 dark:text-gray-400 leading-relaxed text-sm md:text-base">
                                    Perbaikan LCD/LED, penggantian panel, servis power supply, dan perawatan TV berbagai
                                    ukuran dan merk.
                                </p>
                            </div>

                            <!-- Service 4 -->
                            <div
                                class="flex-none w-[calc(100vw-3rem)] md:w-[calc(33.333%-1rem)] group bg-white dark:bg-slate-800 p-6 md:p-8 rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-primary/50 dark:hover:border-primary/50 transition-all duration-300 hover:shadow-lg min-h-[200px] md:min-h-0">
                                <div
                                    class="w-12 h-12 md:w-14 md:h-14 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center mb-4 md:mb-6 group-hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-2xl md:text-3xl">ac_unit</span>
                                </div>
                                <h3 class="text-lg md:text-xl font-bold mb-2 md:mb-3">Servis AC</h3>
                                <p class="text-gray-500 dark:text-gray-400 leading-relaxed text-sm md:text-base">
                                    Perawatan rutin AC, perbaikan kompresor, pengisian freon, pembersihan evaporator,
                                    dan perbaikan sistem pendingin.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Indicators -->
                    <div class="flex md:hidden justify-center mt-6 space-x-2" id="servicesIndicators">
                        <button class="w-2 h-2 rounded-full bg-gray-300 transition-colors duration-300 service-dot"
                            data-index="0"></button>
                        <button class="w-2 h-2 rounded-full bg-gray-300 transition-colors duration-300 service-dot"
                            data-index="1"></button>
                        <button class="w-2 h-2 rounded-full bg-gray-300 transition-colors duration-300 service-dot"
                            data-index="2"></button>
                        <button class="w-2 h-2 rounded-full bg-gray-300 transition-colors duration-300 service-dot"
                            data-index="3"></button>
                    </div>
                </div>

                <!-- Wide Guarantee Card -->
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
                    <!-- Abstract Background Pattern -->
                    <div class="absolute top-0 right-0 w-full h-full opacity-10"
                        style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;">
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section - PERBAIKAN BG FULL PUTIH -->
        <section class="w-screen -mx-[calc((100vw-100%)/2)] py-20 bg-white dark:bg-slate-800">
            <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">
                    <h2 class="text-2xl sm:text-3xl font-bold">Testimoni Pelanggan</h2>
                    <!-- Desktop Navigation Buttons -->
                    <div class="hidden md:flex items-center gap-3">
                        <button id="testimonialPrev"
                            class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 hover:bg-primary hover:text-white transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-gray-100 disabled:hover:text-current">
                            <span class="material-symbols-outlined text-lg">chevron_left</span>
                        </button>
                        <button id="testimonialNext"
                            class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 hover:bg-primary hover:text-white transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-gray-100 disabled:hover:text-current">
                            <span class="material-symbols-outlined text-lg">chevron_right</span>
                        </button>
                    </div>
                </div>

                <!-- Unified Carousel Container -->
                <div class="relative">
                    <div class="overflow-hidden -mx-4 sm:-mx-6 lg:-mx-8">
                        <div id="testimonialCarousel"
                            class="flex transition-transform duration-500 ease-in-out gap-4 md:gap-6 px-4 sm:px-6 lg:px-8 pr-4 sm:pr-6 lg:pr-8">
                            <!-- Testimonial 1 -->
                            <div
                                class="flex-none w-[calc(100vw-3rem)] md:w-[calc(33.333%-1rem)] bg-gray-50 dark:bg-slate-700 p-6 rounded-2xl border border-gray-100 dark:border-gray-600 shadow-sm">
                                <div class="text-primary mb-4 flex">
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                </div>
                                <p class="text-gray-600 dark:text-gray-300 mb-6 line-clamp-3">"Kulkas saya sudah tidak
                                    dingin, teknisi datang tepat waktu dan memperbaiki dengan cepat. Hasilnya bagus dan
                                    garansi jelas."</p>
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gray-300 overflow-hidden shrink-0">
                                        <img alt="User avatar" class="object-cover w-full h-full"
                                            src="https://images.unsplash.com/photo-1494790108755-2616b612b786?auto=format&fit=crop&w=200&q=80" />
                                    </div>
                                    <div>
                                        <h4 class="font-bold">Budi Santoso</h4>
                                        <p class="text-sm text-gray-500">Servis Kulkas Samsung</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Testimonial 2 -->
                            <div
                                class="flex-none w-[calc(100vw-3rem)] md:w-[calc(33.333%-1rem)] bg-gray-50 dark:bg-slate-700 p-6 rounded-2xl border border-gray-100 dark:border-gray-600 shadow-sm">
                                <div class="text-primary mb-4 flex">
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                </div>
                                <p class="text-gray-600 dark:text-gray-300 mb-6 line-clamp-3">"Mesin cuci berisik,
                                    teknisi
                                    sangat profesional dan menjelaskan kerusakannya. Sekarang sudah berjalan normal
                                    kembali."</p>
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gray-300 overflow-hidden shrink-0">
                                        <img alt="User avatar" class="object-cover w-full h-full"
                                            src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=200&q=80" />
                                    </div>
                                    <div>
                                        <h4 class="font-bold">Sari Dewi</h4>
                                        <p class="text-sm text-gray-500">Servis Mesin Cuci LG</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Testimonial 3 -->
                            <div
                                class="flex-none w-[calc(100vw-3rem)] md:w-[calc(33.333%-1rem)] bg-gray-50 dark:bg-slate-700 p-6 rounded-2xl border border-gray-100 dark:border-gray-600 shadow-sm">
                                <div class="text-primary mb-4 flex">
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                    <span class="material-symbols-outlined text-2xl">star</span>
                                </div>
                                <p class="text-gray-600 dark:text-gray-300 mb-6 line-clamp-3">"TV LCD saya muncul
                                    garis-garis, setelah diservis seperti baru lagi. Pelayanan memuaskan dan harga
                                    terjangkau."</p>
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gray-300 overflow-hidden shrink-0">
                                        <img alt="User avatar" class="object-cover w-full h-full"
                                            src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=200&q=80" />
                                    </div>
                                    <div>
                                        <h4 class="font-bold">Ahmad Rizki</h4>
                                        <p class="text-sm text-gray-500">Servis TV Sony Bravia</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Indicators -->
                    <div class="flex md:hidden justify-center mt-6 space-x-2" id="testimonialIndicators">
                        <button class="w-2 h-2 rounded-full bg-gray-300 transition-colors duration-300 testimonial-dot"
                            data-index="0"></button>
                        <button class="w-2 h-2 rounded-full bg-gray-300 transition-colors duration-300 testimonial-dot"
                            data-index="1"></button>
                        <button class="w-2 h-2 rounded-full bg-gray-300 transition-colors duration-300 testimonial-dot"
                            data-index="2"></button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Location & Contact Split -->
        <section class="w-full px-4 sm:px-8 lg:px-12 py-12 flex justify-center">
            <div
                class="w-full max-w-7xl bg-white dark:bg-slate-800 rounded-[2rem] overflow-hidden shadow-soft border border-gray-100 dark:border-gray-700">
                <div class="flex flex-col md:flex-row min-h-[500px]">
                    <!-- Contact Info -->
                    <div class="flex-1 p-8 md:p-12 flex flex-col justify-center">
                        <div class="mb-8">
                            <span class="text-primary font-bold tracking-wider text-sm uppercase mb-2 block">Hubungi
                                Kami</span>
                            <h2 class="text-3xl font-bold mb-4">Lokasi Workshop</h2>
                            <p class="text-gray-500 dark:text-gray-400">Datang langsung untuk konsultasi atau
                                antar-jemput
                                perangkat elektronik Anda.</p>
                        </div>
                        <div class="space-y-6">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-primary">location_on</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg">ProkarElektronik</h4>
                                    <p class="text-gray-500 dark:text-gray-400">Karanggondang, Rt4 Rw2, Mlonggo, Jepara
                                        Regency, Central Java 59452
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-primary">schedule</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg">Jam Operasional</h4>
                                    <p class="text-gray-500 dark:text-gray-400">Senin - Sabtu: 08:00 - 21:00</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-primary">call</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg">Hubungi Kami</h4>
                                    <p class="text-gray-500 dark:text-gray-400">
                                        089504841279<br />info@prokarelektronik.id
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Map Embed -->
                    <div class="flex-1 bg-gray-200 dark:bg-gray-800 relative h-[400px] md:h-auto">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.0545985815284!2d110.71228237499275!3d-6.514773893477648!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7123e1adf86edb%3A0xc0e7d2d2ad9056d3!2sProkar%20Elektronik!5e0!3m2!1sen!2sid!4v1769182302072!5m2!1sen!2sid"
                            class="w-full h-full object-cover opacity-80 mix-blend-multiply dark:mix-blend-overlay"
                            style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Accordion -->
        <section class="w-full px-4 sm:px-8 lg:px-12 py-12 pb-24 flex justify-center">
            <div class="w-full max-w-3xl flex flex-col gap-8">
                <div class="text-center">
                    <h2 class="text-3xl font-bold mb-2">Pertanyaan Umum</h2>
                    <p class="text-gray-500 dark:text-gray-400">Informasi penting tentang layanan servis kami.</p>
                </div>
                <div class="space-y-4">
                    <!-- FAQ Item 1 -->
                    <details
                        class="group bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-gray-700 open:ring-2 open:ring-primary/20 overflow-hidden transition-all">
                        <summary
                            class="flex items-center justify-between p-6 cursor-pointer list-none font-bold text-lg">
                            Berapa lama waktu perbaikan?
                            <span
                                class="material-symbols-outlined transition-transform group-open:rotate-180">expand_more</span>
                        </summary>
                        <div class="px-6 pb-6 text-gray-500 dark:text-gray-400 leading-relaxed">
                            Waktu perbaikan bervariasi tergantung tingkat kerusakan. Servis ringan biasanya 2-4 jam,
                            sedangkan kerusakan kompleks bisa 1-3 hari.
                        </div>
                    </details>

                    <!-- FAQ Item 2 -->
                    <details
                        class="group bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-gray-700 open:ring-2 open:ring-primary/20 overflow-hidden transition-all">
                        <summary
                            class="flex items-center justify-between p-6 cursor-pointer list-none font-bold text-lg">
                            Apakah sparepart original?
                            <span
                                class="material-symbols-outlined transition-transform group-open:rotate-180">expand_more</span>
                        </summary>
                        <div class="px-6 pb-6 text-gray-500 dark:text-gray-400 leading-relaxed">
                            Kami menggunakan sparepart original atau sparepart berkualitas tinggi yang setara dengan
                            original, disesuaikan dengan permintaan dan budget pelanggan.
                        </div>
                    </details>

                    <!-- FAQ Item 3 -->
                    <details
                        class="group bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-gray-700 open:ring-2 open:ring-primary/20 overflow-hidden transition-all">
                        <summary
                            class="flex items-center justify-between p-6 cursor-pointer list-none font-bold text-lg">
                            Apakah ada biaya pengecekan?
                            <span
                                class="material-symbols-outlined transition-transform group-open:rotate-180">expand_more</span>
                        </summary>
                        <div class="px-6 pb-6 text-gray-500 dark:text-gray-400 leading-relaxed">
                            Biaya pengecekan GRATIS jika Anda memutuskan untuk melakukan perbaikan di tempat kami. Jika
                            tidak, dikenakan biaya diagnostik Rp 50.000.
                        </div>
                    </details>
                </div>
            </div>
        </section>
    </main>

    <x-slot name="scripts">
        <script>
            // Testimonial Carousel
            const testimonialCarousel = document.getElementById('testimonialCarousel');
            const testimonialPrevBtn = document.getElementById('testimonialPrev');
            const testimonialNextBtn = document.getElementById('testimonialNext');
            const testimonialDots = document.querySelectorAll('.testimonial-dot');

            if (testimonialCarousel) {
                let currentIndex = 0;
                const totalTestimonials = testimonialCarousel.children.length;
                const isMobile = window.innerWidth < 768;
                const itemsPerView = isMobile ? 1 : 3;
                const maxIndex = Math.max(0, totalTestimonials - itemsPerView);

                function updateButtonState() {
                    if (testimonialPrevBtn && testimonialNextBtn) {
                        const isAtStart = currentIndex === 0;
                        const isAtEnd = currentIndex >= maxIndex;

                        testimonialPrevBtn.disabled = isAtStart;
                        testimonialNextBtn.disabled = isAtEnd;

                        if (isAtStart) {
                            testimonialPrevBtn.classList.add('opacity-40', 'cursor-not-allowed');
                        } else {
                            testimonialPrevBtn.classList.remove('opacity-40', 'cursor-not-allowed');
                        }

                        if (isAtEnd) {
                            testimonialNextBtn.classList.add('opacity-40', 'cursor-not-allowed');
                        } else {
                            testimonialNextBtn.classList.remove('opacity-40', 'cursor-not-allowed');
                        }
                    }
                }

                function updateCarousel() {
                    const slideWidth = testimonialCarousel.children[0].offsetWidth;
                    const gap = isMobile ? 16 : 24;
                    const totalShift = slideWidth + gap;
                    const carouselWidth = testimonialCarousel.offsetWidth;
                    const translatePercent = -(currentIndex * totalShift / carouselWidth * 100);

                    testimonialCarousel.style.transform = `translateX(${translatePercent}%)`;

                    // Update dots untuk mobile
                    if (isMobile && testimonialDots.length > 0) {
                        testimonialDots.forEach((dot, index) => {
                            if (index === currentIndex) {
                                dot.classList.add('bg-primary');
                                dot.classList.remove('bg-gray-300');
                            } else {
                                dot.classList.remove('bg-primary');
                                dot.classList.add('bg-gray-300');
                            }
                        });
                    }

                    updateButtonState();
                }

                function nextTestimonial() {
                    if (currentIndex < maxIndex) {
                        currentIndex += 1;
                        updateCarousel();
                    }
                }

                function prevTestimonial() {
                    if (currentIndex > 0) {
                        currentIndex -= 1;
                        updateCarousel();
                    }
                }

                // Desktop button controls
                if (testimonialPrevBtn && testimonialNextBtn) {
                    testimonialNextBtn.addEventListener('click', nextTestimonial);
                    testimonialPrevBtn.addEventListener('click', prevTestimonial);
                }

                // Dot click functionality untuk mobile
                testimonialDots.forEach((dot, index) => {
                    dot.addEventListener('click', () => {
                        currentIndex = index;
                        updateCarousel();
                    });
                });

                // Initialize carousel
                updateCarousel();

                // Auto-scroll setiap 6 detik
                setInterval(() => {
                    if (currentIndex < maxIndex) {
                        nextTestimonial();
                    }
                }, 6000);

                // Handle window resize
                window.addEventListener('resize', () => {
                    const newIsMobile = window.innerWidth < 768;
                    if (newIsMobile !== isMobile) {
                        location.reload();
                    }
                });
            }

            // Services Carousel
            const servicesCarousel = document.getElementById('servicesCarousel');
            const prevBtn = document.getElementById('servicesPrev');
            const nextBtn = document.getElementById('servicesNext');
            const serviceDots = document.querySelectorAll('.service-dot');

            if (servicesCarousel) {
                let currentIndex = 0;
                const totalServices = servicesCarousel.children.length;
                const isMobile = window.innerWidth < 768;
                const itemsPerView = isMobile ? 1 : 3;
                const maxIndex = Math.max(0, totalServices - itemsPerView);

                function updateButtonState() {
                    if (prevBtn && nextBtn) {
                        const isAtStart = currentIndex === 0;
                        const isAtEnd = currentIndex >= maxIndex;

                        prevBtn.disabled = isAtStart;
                        nextBtn.disabled = isAtEnd;

                        if (isAtStart) {
                            prevBtn.classList.add('opacity-40', 'cursor-not-allowed');
                        } else {
                            prevBtn.classList.remove('opacity-40', 'cursor-not-allowed');
                        }

                        if (isAtEnd) {
                            nextBtn.classList.add('opacity-40', 'cursor-not-allowed');
                        } else {
                            nextBtn.classList.remove('opacity-40', 'cursor-not-allowed');
                        }
                    }
                }

                function updateCarousel() {
                    const slideWidth = servicesCarousel.children[0].offsetWidth;
                    const gap = isMobile ? 16 : 24;
                    const totalShift = slideWidth + gap;
                    const carouselWidth = servicesCarousel.offsetWidth;
                    const translatePercent = -(currentIndex * totalShift / carouselWidth * 100);

                    servicesCarousel.style.transform = `translateX(${translatePercent}%)`;

                    if (isMobile && serviceDots.length > 0) {
                        serviceDots.forEach((dot, index) => {
                            if (index === currentIndex) {
                                dot.classList.add('bg-primary');
                                dot.classList.remove('bg-gray-300');
                            } else {
                                dot.classList.remove('bg-primary');
                                dot.classList.add('bg-gray-300');
                            }
                        });
                    }

                    updateButtonState();
                }

                function nextService() {
                    if (currentIndex < maxIndex) {
                        currentIndex += 1;
                        updateCarousel();
                    }
                }

                function prevService() {
                    if (currentIndex > 0) {
                        currentIndex -= 1;
                        updateCarousel();
                    }
                }

                if (prevBtn && nextBtn) {
                    nextBtn.addEventListener('click', nextService);
                    prevBtn.addEventListener('click', prevService);
                }

                serviceDots.forEach((dot, index) => {
                    dot.addEventListener('click', () => {
                        currentIndex = index;
                        updateCarousel();
                    });
                });

                updateCarousel();

                setInterval(() => {
                    if (currentIndex < maxIndex) {
                        nextService();
                    }
                }, 4000);

                window.addEventListener('resize', () => {
                    const newIsMobile = window.innerWidth < 768;
                    if (newIsMobile !== isMobile) {
                        location.reload();
                    }
                });
            }
        </script>
    </x-slot>
</x-layout>
