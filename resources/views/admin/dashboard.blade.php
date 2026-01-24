<x-layouts.app :title="__('Admin Dashboard')">
    <div class="p-6 sm:p-8 space-y-8 max-w-7xl mx-auto">
        
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">Overview</h1>
                <p class="text-base text-gray-500 dark:text-gray-400 mt-1">Sistem manajemen akses dan ringkasan data pengguna.</p>
            </div>
            <div class="flex items-center gap-2">
                <flux:button icon="printer" variant="outline" size="sm">Export</flux:button>
                <flux:button variant="primary" size="sm" icon="plus">Create Task</flux:button>
            </div>
        </div>

        <hr class="border-gray-200 dark:border-gray-800">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-400 uppercase tracking-wider">User Base</p>
                    <div class="flex items-baseline gap-2 mt-2">
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ \App\Models\User::count() }}</h3>
                        <span class="text-xs font-medium text-green-600 flex items-center">
                            <flux:icon.arrow-trending-up class="w-3 h-3 mr-0.5" /> 12%
                        </span>
                    </div>
                </div>
                <div class="p-3 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg text-indigo-600 dark:text-indigo-400">
                    <flux:icon.users class="w-6 h-6" />
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-400 uppercase tracking-wider">System Roles</p>
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ \Spatie\Permission\Models\Role::count() }}</h3>
                    <p class="text-xs text-gray-500 mt-1">Defined Levels</p>
                </div>
                <div class="p-3 bg-emerald-50 dark:bg-emerald-900/30 rounded-lg text-emerald-600 dark:text-emerald-400">
                    <flux:icon.shield-check class="w-6 h-6" />
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Permissions</p>
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ \Spatie\Permission\Models\Permission::count() }}</h3>
                    <p class="text-xs text-gray-500 mt-1">Capabilities</p>
                </div>
                <div class="p-3 bg-amber-50 dark:bg-amber-900/30 rounded-lg text-amber-600 dark:text-amber-400">
                    <flux:icon.key class="w-6 h-6" />
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Recent Users Joined</h3>
                <flux:button variant="ghost" size="sm" :href="route('admin.users.index')" wire:navigate>View All</flux:button>
            </div>
            
            <div class="overflow-x-auto text-sm">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 dark:bg-gray-900/50 text-gray-500 font-medium border-b border-gray-100 dark:border-gray-700">
                        <tr>
                            <th class="px-6 py-3">Full Name</th>
                            <th class="px-6 py-3">Email Address</th>
                            <th class="px-6 py-3">Joined Date</th>
                            <th class="px-6 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach(\App\Models\User::latest()->take(5)->get() as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/20 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center font-bold text-gray-700 dark:text-gray-300">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $user->created_at->translatedFormat('d M Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <flux:badge variant="pill" size="sm" color="success" class="px-3">Member</flux:badge>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>