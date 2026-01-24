<div class="p-6">
    <div class="mb-6">
        <div class="flex items-center gap-2 mb-2">
            <flux:button 
                :href="route('admin.services.index')" 
                wire:navigate 
                variant="ghost" 
                size="sm"
                icon="arrow-left"
            >
                Kembali ke Daftar Servis
            </flux:button>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tambah Servis Baru</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Tambahkan layanan servis baru yang akan ditampilkan di website</p>
    </div>

    <div class="max-w-2xl">
        <form wire:submit="save" class="space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="space-y-4">
                    <div>
                        <flux:field>
                            <flux:label>Nama Servis</flux:label>
                            <flux:input 
                                wire:model="name" 
                                placeholder="contoh: Servis Kulkas, Servis AC"
                                required
                            />
                            <flux:error name="name" />
                        </flux:field>
                    </div>

                    <div>
                        <flux:field>
                            <flux:label>Icon (Material Symbols)</flux:label>
                            <flux:input 
                                wire:model.live="icon" 
                                placeholder="contoh: kitchen, laundry, tv, ac_unit"
                                required
                            />
                            <flux:error name="icon" />
                            <flux:description>
                                Gunakan nama icon dari <a href="https://fonts.google.com/icons" target="_blank" class="text-primary hover:underline">Material Symbols</a>. Contoh: kitchen, laundry, tv, ac_unit, microwave
                            </flux:description>
                        </flux:field>
                        
                        @if($icon)
                            <div class="mt-2 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Preview Icon:</p>
                                <div class="w-14 h-14 rounded-full {{ $icon_color === 'blue' ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : '' }}
                                                                    {{ $icon_color === 'green' ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400' : '' }}
                                                                    {{ $icon_color === 'purple' ? 'bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400' : '' }}
                                                                    {{ $icon_color === 'orange' ? 'bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400' : '' }}
                                                                    {{ $icon_color === 'red' ? 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400' : '' }}
                                                                    {{ $icon_color === 'yellow' ? 'bg-yellow-50 dark:bg-yellow-900/20 text-yellow-600 dark:text-yellow-400' : '' }}
                                                                    flex items-center justify-center">
                                    <span class="material-symbols-outlined text-3xl">{{ $icon }}</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div>
                        <flux:field>
                            <flux:label>Warna Icon</flux:label>
                            <flux:select wire:model.live="icon_color" required>
                                <option value="blue">Biru</option>
                                <option value="green">Hijau</option>
                                <option value="purple">Ungu</option>
                                <option value="orange">Orange</option>
                                <option value="red">Merah</option>
                                <option value="yellow">Kuning</option>
                            </flux:select>
                            <flux:error name="icon_color" />
                        </flux:field>
                    </div>

                    <div>
                        <flux:field>
                            <flux:label>Deskripsi</flux:label>
                            <flux:textarea 
                                wire:model="description" 
                                placeholder="Jelaskan detail layanan servis ini"
                                rows="4"
                                required
                            />
                            <flux:error name="description" />
                        </flux:field>
                    </div>

                    <div>
                        <flux:field>
                            <flux:label>Urutan Tampilan</flux:label>
                            <flux:input 
                                type="number" 
                                wire:model="order" 
                                min="0"
                                placeholder="0"
                            />
                            <flux:error name="order" />
                            <flux:description>
                                Angka lebih kecil akan ditampilkan lebih dulu. Contoh: 1, 2, 3
                            </flux:description>
                        </flux:field>
                    </div>

                    <div>
                        <flux:field>
                            <flux:checkbox wire:model="is_active" label="Aktifkan servis ini" />
                            <flux:description>
                                Hanya servis yang aktif yang akan ditampilkan di website
                            </flux:description>
                        </flux:field>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <flux:button 
                    :href="route('admin.services.index')" 
                    wire:navigate 
                    variant="ghost"
                >
                    Batal
                </flux:button>
                <flux:button type="submit" variant="primary" icon="plus">
                    Simpan Servis
                </flux:button>
            </div>
        </form>
    </div>
</div>
