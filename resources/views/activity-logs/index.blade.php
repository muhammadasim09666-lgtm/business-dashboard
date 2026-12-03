<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Activity Log') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Admin only. {{ $logs->total() }} event(s) recorded — user created/updated/deleted and logins.</p>

                    <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                        <table class="w-full min-w-[640px] text-left text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">When</th>
                                    <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Who</th>
                                    <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Action</th>
                                    <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">What happened</th>
                                    <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">IP</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @forelse ($logs as $log)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-4 py-3 whitespace-nowrap text-gray-600 dark:text-gray-300">{{ $log->created_at->format('Y-m-d H:i') }}</td>
                                        <td class="px-4 py-3 font-medium">{{ $log->user?->name ?? 'System' }}</td>
                                        <td class="px-4 py-3"><span class="inline-block rounded-full bg-indigo-100 dark:bg-indigo-900 px-2 py-0.5 text-xs font-medium text-indigo-800 dark:text-indigo-200">{{ $log->action }}</span></td>
                                        <td class="px-4 py-3">{{ $log->description }}</td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $log->ip_address ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-4 py-10 text-center text-gray-500 dark:text-gray-400">No activity recorded yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">{{ $logs->links() }}</div>
                    <p class="mt-6 text-sm"><a href="/users" class="text-red-600 dark:text-red-400 hover:underline">← Back to users</a></p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
