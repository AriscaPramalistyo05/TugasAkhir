<div class="p-6">
    <div class="mb-6">
        <div class="flex items-center gap-2 mb-2">
            <flux:button 
                :href="route('admin.permissions.index')" 
                wire:navigate 
                variant="ghost" 
                size="sm"
                icon="arrow-left"
            >
                Kembali ke Daftar Permission
            </flux:button>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tambah Permission Baru</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Buat permission baru untuk mengontrol akses sistem</p>
    </div>

    <div class="max-w-2xl">
        <form wire:submit="save" class="space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="space-y-4">
                    <div>
                        <flux:field>
                            <flux:label>Nama Permission (Kode Sistem)</flux:label>
                            <flux:input 
                                wire:model="name" 
                                placeholder="contoh: users.view, roles.create"
                                required
                            />
                            <flux:error name="name" />
                            <flux:description>
                                Gunakan format: modul.aksi (contoh: users.view, roles.edit). Gunakan huruf kecil dan titik sebagai pemisah.
                            </flux:description>
                        </flux:field>
                    </div>

                    <div>
                        <flux:field>
                            <flux:label>Nama Tampilan (User-Friendly)</flux:label>
                            <flux:input 
                                wire:model="display_name" 
                                placeholder="contoh: Lihat Data User, Tambah Role Baru"
                            />
                            <flux:error name="display_name" />
                            <flux:description>
                                Nama yang mudah dipahami oleh pengguna awam. Contoh: "Lihat Data User", "Edit Role"
                            </flux:description>
                        </flux:field>
                    </div>

                    <div>
                        <flux:field>
                            <flux:label>Deskripsi</flux:label>
                            <flux:textarea 
                                wire:model="description" 
                                placeholder="Jelaskan apa yang bisa dilakukan dengan permission ini"
                                rows="3"
                            />
                            <flux:error name="description" />
                            <flux:description>
                                Penjelasan detail tentang fungsi permission ini.
                            </flux:description>
                        </flux:field>
                    </div>

                    <div>
                        <flux:field>
                            <flux:label>Kategori/Grup</flux:label>
                            <flux:select wire:model="group">
                                <option value="">Pilih Kategori</option>
                                <option value="User Management">User Management</option>
                                <option value="Access Control">Access Control</option>
                                <option value="Content Management">Content Management</option>
                                <option value="System Settings">System Settings</option>
                            </flux:select>
                            <flux:error name="group" />
                            <flux:description>
                                Kelompokkan permission berdasarkan modul/fitur.
                            </flux:description>
                        </flux:field>
                    </div>

                    <div>
                        <flux:field>
                            <flux:label>Guard</flux:label>
                            <flux:select wire:model="guard_name" required>
                                <option value="web">Web (Aplikasi Browser)</option>
                                <option value="api">API (Mobile/External)</option>
                            </flux:select>
                            <flux:error name="guard_name" />
                            <flux:description>
                                Pilih "Web" untuk aplikasi browser, "API" untuk mobile app atau layanan eksternal.
                            </flux:description>
                        </flux:field>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <flux:button 
                    :href="route('admin.permissions.index')" 
                    wire:navigate 
                    variant="ghost"
                >
                    Batal
                </flux:button>
                <flux:button type="submit" variant="primary" icon="plus">
                    Simpan Permission
                </flux:button>
            </div>
        </form>
    </div>
</div>