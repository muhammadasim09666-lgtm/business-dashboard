<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                    <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                        <a href="/users" class="text-red-600 dark:text-red-400 hover:underline">Manage users →</a>
                        @can('manage-users')
                        · <a href="/activity-log" class="text-red-600 dark:text-red-400 hover:underline">View activity log →</a>
                        @endcan
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
