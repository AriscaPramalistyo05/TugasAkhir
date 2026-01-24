<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Shopping Cart - ReNew Tech</title>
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
                        "brand-green": "#00AA5B",
                        "brand-green-hover": "#00934E",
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
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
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
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-[#111118] dark:text-white mb-2">Keranjang Belanja</h1>
            <p class="text-text-muted dark:text-gray-400 text-base">Kelola produk dan layanan di keranjang Anda</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
            <!-- Left Column - Items List -->
            <div class="lg:col-span-8 flex flex-col gap-6">
                <!-- Action Bar -->
                <div class="bg-white dark:bg-[#1e1e2d] rounded-3xl p-4 md:p-6 shadow-lg flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <input id="select-all" class="w-5 h-5 text-brand-green bg-white border-gray-300 rounded focus:ring-brand-green dark:bg-[#2a2a3c] dark:border-gray-600 dark:checked:bg-brand-green dark:checked:border-brand-green cursor-pointer transition-all" type="checkbox"/>
                        <label for="select-all" class="text-base font-semibold text-[#111118] dark:text-white cursor-pointer">
                            Pilih Semua (<span id="selected-count">0</span>/<span id="total-items">2</span>)
                        </label>
                    </div>
                    <button id="delete-btn" class="text-red-500 font-bold text-sm hover:text-red-600 transition-colors hidden cursor-pointer flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">delete</span>
                        Hapus yang Dipilih
                    </button>
                </div>

                <!-- Cart Items -->
                <div class="bg-white dark:bg-[#1e1e2d] rounded-3xl shadow-lg divide-y divide-gray-200 dark:divide-[#2a2a3c]">
                    <!-- Item 1 -->
                    <div class="p-4 md:p-6">
                        <div class="flex gap-3 md:gap-4 items-start">
                            <div class="pt-1 shrink-0">
                                <input class="item-checkbox w-5 h-5 text-brand-green bg-white border-gray-300 rounded focus:ring-brand-green dark:bg-[#2a2a3c] dark:border-gray-600 dark:checked:bg-brand-green dark:checked:border-brand-green cursor-pointer transition-all" type="checkbox" data-price="4500000"/>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-4 flex-1 w-full">
                                <div class="shrink-0 w-full sm:w-24">
                                    <img alt="iPhone 11" class="w-full h-48 sm:h-24 object-cover rounded-2xl border border-gray-200 dark:border-[#2a2a3c] bg-gray-100" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCe9p6MJsXQfR43OizFbRM3rF3zVSLITCsqFqinAHHjOcQMknSHzEWGyFikuYjccFhBMO8_S3k4gc85tPyZHMACrkf-Fkya_dfcs4eWFN1AYrGcSPbqBSiofUm5gub8K1-qmBaBJEaMug_orzd3eNfFlTMCQqVBX-QpvALVrkbKq0qEnav22cU19uouz-XlwohYVky0mMhelSSEK8OYHER_5u-gxlo3CjWVzXv6looBemUQyDIV379yDjZLLomY_o1kb_-iwZ9iwXU"/>
                                </div>
                                <div class="flex-1 w-full flex flex-col justify-between">
                                    <div>
                                        <div class="flex flex-col sm:flex-row justify-between items-start gap-2 sm:gap-4">
                                            <h3 class="text-lg font-bold text-[#111118] dark:text-white leading-snug line-clamp-2">iPhone 11 (Refurbished) - 64GB Midnight Green</h3>
                                            <p class="text-lg font-bold text-[#111118] dark:text-white whitespace-nowrap">Rp 4.500.000</p>
                                        </div>
                                        <div class="mt-3 inline-flex items-center px-3 py-1.5 rounded-full bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 text-xs font-bold uppercase tracking-wider">
                                            <span class="material-symbols-outlined text-sm mr-1">verified</span> Like New
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap items-center justify-between gap-3 mt-6">
                                        <div class="flex items-center gap-2">
                                            <button class="text-text-muted hover:text-pink-500 transition-colors flex items-center justify-center p-2 rounded-full hover:bg-pink-50 dark:hover:bg-pink-900/20 cursor-pointer" title="Move to Wishlist">
                                                <span class="material-symbols-outlined text-xl">favorite</span>
                                            </button>
                                            <button class="text-text-muted hover:text-red-500 transition-colors flex items-center justify-center p-2 rounded-full hover:bg-red-50 dark:hover:bg-red-900/20 cursor-pointer" title="Remove">
                                                <span class="material-symbols-outlined text-xl">delete</span>
                                            </button>
                                        </div>
                                        <div class="flex items-center border border-gray-200 dark:border-[#2a2a3c] rounded-xl h-10 bg-gray-50 dark:bg-[#2a2a3c]/50">
                                            <button class="quantity-decrease w-10 h-full flex items-center justify-center text-text-muted hover:text-brand-green hover:bg-brand-green/5 rounded-l-xl transition-colors cursor-pointer">
                                                <span class="material-symbols-outlined text-base">remove</span>
                                            </button>
                                            <span class="quantity-display w-10 text-center text-base font-bold text-[#111118] dark:text-white">1</span>
                                            <button class="quantity-increase w-10 h-full flex items-center justify-center text-text-muted hover:text-brand-green hover:bg-brand-green/5 rounded-r-xl transition-colors cursor-pointer">
                                                <span class="material-symbols-outlined text-base">add</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="p-4 md:p-6">
                        <div class="flex gap-3 md:gap-4 items-start">
                            <div class="pt-1 shrink-0">
                                <input class="item-checkbox w-5 h-5 text-brand-green bg-white border-gray-300 rounded focus:ring-brand-green dark:bg-[#2a2a3c] dark:border-gray-600 dark:checked:bg-brand-green dark:checked:border-brand-green cursor-pointer transition-all" type="checkbox" data-price="750000"/>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-4 flex-1 w-full">
                                <div class="shrink-0 w-full sm:w-24">
                                    <img alt="Repair Service" class="w-full h-48 sm:h-24 object-cover rounded-2xl border border-gray-200 dark:border-[#2a2a3c] bg-gray-100" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBPDp2tEG8VFTcN77-2jo6-6WREuqdZKe2ZLZ5f4nO4kCrO8yI-BaX2aJmOM8ERK3LdwyflNSvz7ZgxbuIVronQ0xmfJeOxG5hFzgkAwa3R7MT52viZwBWVZVV46sZQ_QGIsfu4egy5Xc4YE4pWoL2OG9vkd26KGelAYi9xZp2nz2eE8hCxwa-PIwWjdyCr84wTERDJgxWKNVwygNJBExxxvdrSRZbS1WDMQJj1bHg1sBcllGc1lvc-Ef5QRENPO38fCwN71ajBU7M"/>
                                </div>
                                <div class="flex-1 w-full flex flex-col justify-between">
                                    <div>
                                        <div class="flex flex-col sm:flex-row justify-between items-start gap-2 sm:gap-4">
                                            <h3 class="text-lg font-bold text-[#111118] dark:text-white leading-snug line-clamp-2">Screen Repair Service - iPhone X OLED Panel</h3>
                                            <p class="text-lg font-bold text-[#111118] dark:text-white whitespace-nowrap">Rp 750.000</p>
                                        </div>
                                        <div class="mt-3 inline-flex items-center px-3 py-1.5 rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 text-xs font-bold uppercase tracking-wider">
                                            <span class="material-symbols-outlined text-sm mr-1">build</span> Service
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap items-center justify-between gap-3 mt-6">
                                        <div class="flex items-center gap-2">
                                            <button class="text-text-muted hover:text-pink-500 transition-colors flex items-center justify-center p-2 rounded-full hover:bg-pink-50 dark:hover:bg-pink-900/20 cursor-pointer" title="Move to Wishlist">
                                                <span class="material-symbols-outlined text-xl">favorite</span>
                                            </button>
                                            <button class="text-text-muted hover:text-red-500 transition-colors flex items-center justify-center p-2 rounded-full hover:bg-red-50 dark:hover:bg-red-900/20 cursor-pointer" title="Remove">
                                                <span class="material-symbols-outlined text-xl">delete</span>
                                            </button>
                                        </div>
                                        <div class="flex items-center border border-gray-200 dark:border-[#2a2a3c] rounded-xl h-10 bg-gray-50 dark:bg-[#2a2a3c]/50">
                                            <button class="quantity-decrease w-10 h-full flex items-center justify-center text-text-muted hover:text-brand-green hover:bg-brand-green/5 rounded-l-xl transition-colors cursor-pointer">
                                                <span class="material-symbols-outlined text-base">remove</span>
                                            </button>
                                            <span class="quantity-display w-10 text-center text-base font-bold text-[#111118] dark:text-white">1</span>
                                            <button class="quantity-increase w-10 h-full flex items-center justify-center text-text-muted hover:text-brand-green hover:bg-brand-green/5 rounded-r-xl transition-colors cursor-pointer">
                                                <span class="material-symbols-outlined text-base">add</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Order Summary -->
            <div class="lg:col-span-4">
                <div class="sticky top-6">
                    <div class="bg-white dark:bg-[#1e1e2d] rounded-3xl p-6 shadow-lg">
                        <h2 class="text-xl font-bold text-[#111118] dark:text-white mb-6">Ringkasan Belanja</h2>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between items-center">
                                <span class="text-text-muted">Subtotal</span>
                                <span class="text-lg font-bold text-[#111118] dark:text-white" id="subtotal">Rp 5.250.000</span>
                            </div>
                        </div>

                        <div class="h-px w-full bg-gray-200 dark:bg-[#2a2a3c] my-6"></div>

                        <div class="flex justify-between items-center mb-8">
                            <span class="text-lg font-medium text-[#111118] dark:text-white">Total</span>
                            <span class="text-2xl font-extrabold text-primary" id="total">Rp 5.250.000</span>
                        </div>

                        <button
                            class="w-full h-14 bg-brand-green hover:bg-brand-green-hover text-white rounded-xl font-bold text-lg flex items-center justify-center gap-3 transition-all hover:shadow-xl hover:shadow-brand-green/30 active:scale-[0.98] cursor-pointer"
                            onclick="window.location.href='{{ route('checkout') }}'">
                            Beli (<span id="checkout-count">0</span>)
                        </button>

                        <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-[#2a2a3c]">
                            <span class="material-symbols-outlined text-green-500">verified</span>
                            <p class="text-sm text-text-muted">Transaksi aman dan terjamin</p>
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
            // Elements
            const selectAllCheckbox = document.getElementById('select-all');
            const itemCheckboxes = document.querySelectorAll('.item-checkbox');
            const deleteBtn = document.getElementById('delete-btn');
            const selectedCountElement = document.getElementById('selected-count');
            const checkoutCountElement = document.getElementById('checkout-count');
            const totalItemsElement = document.getElementById('total-items');
            const subtotalElement = document.getElementById('subtotal');
            const totalElement = document.getElementById('total');
            
            // Initialize total items count
            totalItemsElement.textContent = itemCheckboxes.length;
            
            // Update selected count and delete button visibility
            function updateSelection() {
                const checkedItems = Array.from(itemCheckboxes).filter(cb => cb.checked);
                const checkedCount = checkedItems.length;
                
                // Update selected count
                selectedCountElement.textContent = checkedCount;
                checkoutCountElement.textContent = checkedCount;
                
                // Show/hide delete button
                if (checkedCount > 0) {
                    deleteBtn.classList.remove('hidden');
                } else {
                    deleteBtn.classList.add('hidden');
                }
                
                // Update select all checkbox state
                selectAllCheckbox.checked = checkedCount === itemCheckboxes.length;
                selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < itemCheckboxes.length;
                
                // Calculate and update total
                calculateTotal();
            }
            
            // Calculate total price
            function calculateTotal() {
                let total = 0;
                itemCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        const price = parseInt(checkbox.dataset.price);
                        const quantity = parseInt(checkbox.closest('.p-4, .p-6').querySelector('.quantity-display').textContent);
                        total += price * quantity;
                    }
                });
                
                // Format currency
                const formatCurrency = (amount) => {
                    return 'Rp ' + amount.toLocaleString('id-ID');
                };
                
                subtotalElement.textContent = formatCurrency(total);
                totalElement.textContent = formatCurrency(total);
            }
            
            // Quantity adjustment
            function setupQuantityButtons() {
                document.querySelectorAll('.quantity-increase').forEach(button => {
                    button.addEventListener('click', function() {
                        const quantityDisplay = this.previousElementSibling;
                        let quantity = parseInt(quantityDisplay.textContent);
                        quantity++;
                        quantityDisplay.textContent = quantity;
                        calculateTotal();
                    });
                });
                
                document.querySelectorAll('.quantity-decrease').forEach(button => {
                    button.addEventListener('click', function() {
                        const quantityDisplay = this.nextElementSibling;
                        let quantity = parseInt(quantityDisplay.textContent);
                        if (quantity > 1) {
                            quantity--;
                            quantityDisplay.textContent = quantity;
                            calculateTotal();
                        }
                    });
                });
            }
            
            // Setup event listeners
            function setupEventListeners() {
                // Select all checkbox
                selectAllCheckbox.addEventListener('change', function() {
                    itemCheckboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    updateSelection();
                });
                
                // Individual item checkboxes
                itemCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', updateSelection);
                });
                
                // Delete button
                deleteBtn.addEventListener('click', function() {
                    const checkedItems = Array.from(itemCheckboxes).filter(cb => cb.checked);
                    if (checkedItems.length > 0) {
                        if (confirm(`Apakah Anda yakin ingin menghapus ${checkedItems.length} item dari keranjang?`)) {
                            // In a real app, this would make an API call
                            checkedItems.forEach(checkbox => {
                                const itemElement = checkbox.closest('.p-4, .p-6');
                                itemElement.style.opacity = '0';
                                itemElement.style.transform = 'translateX(-20px)';
                                setTimeout(() => {
                                    itemElement.remove();
                                    // Update total items count
                                    const remainingItems = document.querySelectorAll('.item-checkbox');
                                    totalItemsElement.textContent = remainingItems.length;
                                    updateSelection();
                                }, 300);
                            });
                        }
                    }
                });
                
                // Individual delete buttons
                document.querySelectorAll('button[title="Remove"]').forEach(button => {
                    button.addEventListener('click', function() {
                        const itemElement = this.closest('.p-4, .p-6');
                        const checkbox = itemElement.querySelector('.item-checkbox');
                        
                        if (confirm('Apakah Anda yakin ingin menghapus item ini dari keranjang?')) {
                            itemElement.style.opacity = '0';
                            itemElement.style.transform = 'translateX(-20px)';
                            setTimeout(() => {
                                itemElement.remove();
                                // Update total items count
                                const remainingItems = document.querySelectorAll('.item-checkbox');
                                totalItemsElement.textContent = remainingItems.length;
                                updateSelection();
                            }, 300);
                        }
                    });
                });
                
                // Wishlist buttons
                document.querySelectorAll('button[title="Move to Wishlist"]').forEach(button => {
                    button.addEventListener('click', function() {
                        const itemElement = this.closest('.p-4, .p-6');
                        const itemName = itemElement.querySelector('h3').textContent;
                        alert(`"${itemName}" telah dipindahkan ke wishlist!`);
                    });
                });
                
                // Checkout button
                document.querySelector('button:has(span[id="checkout-count"])').addEventListener('click', function() {
                    const checkedCount = parseInt(checkoutCountElement.textContent);
                    if (checkedCount > 0) {
                        alert(`Proses checkout untuk ${checkedCount} item dimulai!`);
                        // In a real app, this would redirect to checkout page
                    } else {
                        alert('Pilih minimal 1 item untuk checkout!');
                    }
                });
                
                // Mobile menu toggle
                const mobileMenuBtn = document.getElementById('mobile-menu-btn');
                const mobileMenuIcon = document.getElementById('menu-icon');
                
                mobileMenuBtn.addEventListener('click', function() {
                    mobileMenuIcon.textContent = mobileMenuIcon.textContent === 'menu' ? 'close' : 'menu';
                });
            }
            
            // Initialize
            function init() {
                setupQuantityButtons();
                setupEventListeners();
                updateSelection(); // Initial update
            }
            
            // Start the app
            init();
        });
    </script>
</body>
</html>