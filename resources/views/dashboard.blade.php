<x-app-layout>
    <!-- Header -->
    <x-slot name="header">
        <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Dashboard') }}
            </h2>
        </div>

        <!-- Main body -->
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 flex space-x-6">
        <!-- Sidebar -->
        <aside class="w-64 bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 flex-shrink-0">
            <nav class="space-y-2">
                <a href="{{ route('users.index') }}"
                   class="block px-4 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    Users
                </a>
                <a href="{{ route('orders.index') }}"
                   class="block px-4 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    Orders
                </a>
                <a href="{{ route('reports.index') }}"
                   class="block px-4 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    Reports
                </a>
                <a href="{{ route('settings.index') }}"
                   class="block px-4 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    Settings
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 bg-white dark:bg-gray-800 shadow-md rounded-lg p-6 space-y-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gray-50 dark:bg-gray-700 p-5 rounded-lg shadow flex flex-col">
                    <p class="text-gray-500 dark:text-gray-300 text-sm">Total Users</p>
                    <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">
                        {{ \App\Models\User::count() }}
                    </h3>
                </div>

                <div class="bg-gray-50 dark:bg-gray-700 p-5 rounded-lg shadow flex flex-col">
                    <p class="text-gray-500 dark:text-gray-300 text-sm">New Orders</p>
                    <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">
                        12
                    </h3>
                </div>

                <div class="bg-gray-50 dark:bg-gray-700 p-5 rounded-lg shadow flex flex-col">
                    <p class="text-gray-500 dark:text-gray-300 text-sm">Pending Tasks</p>
                    <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">
                        7
                    </h3>
                </div>

                <div class="bg-gray-50 dark:bg-gray-700 p-5 rounded-lg shadow flex flex-col">
                    <p class="text-gray-500 dark:text-gray-300 text-sm">Revenue Today</p>
                    <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">
                        $0.00
                    </h3>
                </div>
            </div>

            <!-- Recent Users Table -->
            <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-md overflow-x-auto">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Recent Users</h3>
                <table class="min-w-full text-left text-gray-600 dark:text-gray-300">
                    <thead class="border-b border-gray-300 dark:border-gray-600">
                        <tr>
                            <th class="px-4 py-2">Name</th>
                            <th class="px-4 py-2">Email</th>
                            <th class="px-4 py-2">Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\User::latest()->take(5)->get() as $user)
                            <tr class="border-b border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                <td class="px-4 py-2">{{ $user->name }}</td>
                                <td class="px-4 py-2">{{ $user->email }}</td>
                                <td class="px-4 py-2">{{ $user->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    </x-slot>
</x-app-layout>
