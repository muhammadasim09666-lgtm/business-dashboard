<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Users — Business Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 font-sans text-stone-900 min-h-screen p-4 sm:p-6 lg:p-10">
    <div class="mx-auto max-w-5xl">
        <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold sm:text-3xl">Users</h1>
                    <p class="mt-1 text-sm text-stone-500">Week 2 — Business Dashboard. {{ $users->total() }} total users, showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}.</p>
                </div>
                @can('manage-users')
                <a href="/users/create" class="inline-flex items-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">+ Add user</a>
                <a href="/users/import" class="inline-flex items-center rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50">Import CSV</a>
                <a href="/users/export" class="inline-flex items-center rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50">Export Excel</a>
                @endcan
            </div>

            @if (session('success'))
                <div id="toast" class="mt-4 flex items-start justify-between gap-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800" role="status">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="document.getElementById('toast').remove()" class="font-bold" aria-label="Dismiss">×</button>
                </div>
            @endif

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-lg border border-stone-200 bg-stone-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">Total users</p>
                    <p class="mt-1 text-2xl font-bold">{{ $stats['total'] ?? $users->total() }}</p>
                </div>
                <div class="rounded-lg border border-stone-200 bg-stone-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">Active users</p>
                    <p class="mt-1 text-2xl font-bold">{{ $stats['active'] ?? '—' }}</p>
                </div>
                <div class="rounded-lg border border-stone-200 bg-stone-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">Admins</p>
                    <p class="mt-1 text-2xl font-bold">{{ $stats['admin'] ?? '—' }}</p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
                <div class="rounded-lg border border-stone-200 p-4">
                    <h2 class="text-sm font-semibold">Users per month</h2>
                    <p class="text-xs text-stone-500">All seeded users are from 2026-12, so this chart has one bar for now.</p>
                    <div class="relative mt-2 h-56"><canvas id="chart-month"></canvas></div>
                </div>
                <div class="rounded-lg border border-stone-200 p-4">
                    <h2 class="text-sm font-semibold">Users by role</h2>
                    <p class="text-xs text-stone-500">Admin vs user, from the live database.</p>
                    <div class="relative mt-2 h-56"><canvas id="chart-role"></canvas></div>
                </div>
            </div>

            <div class="mt-6 rounded-lg border border-indigo-200 bg-indigo-50 p-4">
                <h2 class="text-sm font-semibold text-indigo-900">Ask your data</h2>
                <p class="mt-1 text-xs text-indigo-700">Days 19–20 — ask about the live user data, e.g. “How many admins?” or “How many new users this month?” <strong>Offline demo mode:</strong> answers come from live database counts, no AI key needed. Add a <code>GEMINI_API_KEY</code> to <code>.env</code> to enable real AI answers.</p>
                <form method="POST" action="/users/ask" class="mt-3 flex flex-col gap-2 sm:flex-row">
                    @csrf
                    <input type="text" name="question" value="{{ session('ai_question') ?? old('question') }}" placeholder="Ask about your users…" required maxlength="500" class="flex-1 rounded-lg border border-indigo-200 bg-white px-3 py-2 text-sm focus:border-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-600">
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Ask</button>
                </form>
                @if (session('ai_answer'))
                    <div class="mt-3 rounded-lg border border-indigo-200 bg-white px-4 py-3 text-sm">
                        <p><strong>Q:</strong> {{ session('ai_question') }}</p>
                        <p class="mt-1"><strong>A:</strong> {{ session('ai_answer') }}</p>
                        <p class="mt-1 text-xs text-stone-500">Answered in {{ session('ai_mode') === 'gemini' ? 'Gemini AI' : 'offline demo' }} mode.</p>
                    </div>
                @endif
                @error('question')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div id="search-app">
                <form method="GET" action="/users" class="mt-6 flex flex-col gap-2 sm:flex-row" id="search-form">
                    <input type="text" name="search" v-model="searchText" placeholder="Search by name or email…" class="flex-1 rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-1 focus:ring-red-600">
                    <button type="submit" class="rounded-lg bg-stone-900 px-4 py-2 text-sm font-semibold text-white hover:bg-stone-700">Search</button>
                    @if (!empty($search))
                        <a href="/users" class="self-center text-sm text-red-600 hover:underline">Clear</a>
                    @endif
                </form>
                <p class="mt-1 text-xs text-stone-500">[[ hint ]]</p>
            </div>

            <div class="mt-6 overflow-x-auto rounded-lg border border-stone-200">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-stone-500">Name</th>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-stone-500">Email</th>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-stone-500">Role</th>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-stone-500">Status</th>
                            <th class="hidden px-4 py-3 text-xs font-semibold uppercase tracking-wide text-stone-500 sm:table-cell">Created</th>
                            @can('manage-users')
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-stone-500">Actions</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($users as $user)
                            <tr class="hover:bg-stone-50">
                                <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                                <td class="px-4 py-3 text-stone-600">{{ $user->email }}</td>
                                <td class="px-4 py-3"><span class="inline-block rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-medium text-indigo-800">{{ $user->role }}</span></td>
                                <td class="px-4 py-3"><span class="inline-block rounded-full px-2 py-0.5 text-xs font-medium {{ $user->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $user->status }}</span></td>
                                <td class="hidden px-4 py-3 text-stone-600 sm:table-cell">{{ $user->created_at->format('Y-m-d') }}</td>
                                @can('manage-users')
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <a href="/users/{{ $user->id }}/edit" class="mr-3 text-sm font-medium text-red-600 hover:underline">Edit</a>
                                    <form method="POST" action="/users/{{ $user->id }}" class="inline" onsubmit="return confirm('Delete {{ $user->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cursor-pointer text-sm font-medium text-red-700 hover:underline">Delete</button>
                                    </form>
                                </td>
                                @endcan
                            </tr>
                        @empty
                            <tr><td colspan="{{ auth()->user()->can('manage-users') ? 6 : 5 }}" class="px-4 py-10 text-center text-stone-500">No users found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->total() === 0)
                <div class="mt-6 rounded-lg border border-dashed border-stone-300 bg-stone-50 px-6 py-10 text-center">
                    @if (!empty($search))
                        <p class="text-lg font-semibold">No users match “{{ $search }}”.</p>
                        <p class="mt-1 text-sm text-stone-500">Try a different name or email, or clear the search.</p>
                        <a href="/users" class="mt-4 inline-block rounded-lg bg-stone-900 px-4 py-2 text-sm font-semibold text-white">Clear search</a>
                    @else
                        <p class="text-lg font-semibold">No users yet.</p>
                        <p class="mt-1 text-sm text-stone-500">Add your first user to get the dashboard started.</p>
                        @can('manage-users')
                        <a href="/users/create" class="mt-4 inline-block rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white">+ Add the first user</a>
                        @endcan
                    @endif
                </div>
            @endif

            <div class="mt-6">{{ $users->links() }}</div>
            <p class="mt-6 text-sm"><a href="/" class="text-red-600 hover:underline">← Back to home</a></p>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        // Day 10 charts: real counts from the controller.
        var chartData = @json($charts);
        if (window.Chart) {
            new Chart(document.getElementById('chart-month'), {
                type: 'bar',
                data: { labels: chartData.months, datasets: [{ label: 'Users', data: chartData.monthTotals, backgroundColor: '#dc2626' }] },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
            });
            new Chart(document.getElementById('chart-role'), {
                type: 'doughnut',
                data: { labels: chartData.roles, datasets: [{ data: chartData.roleTotals, backgroundColor: ['#4f46e5', '#16a34a'] }] },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }
        // Day 9 loading state: show feedback while the search submits.
        document.getElementById('search-form').addEventListener('submit', function () {
            var btn = this.querySelector('button[type="submit"]');
            if (btn) { btn.disabled = true; btn.textContent = 'Searching…'; }
        });
        // Day 12: auto-hide the success toast after 5 seconds.
        var toast = document.getElementById('toast');
        if (toast) { setTimeout(function () { toast.remove(); }, 5000); }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/vue@3.4.31/dist/vue.global.prod.js"></script>
    <script>
        // Day 11: lightweight Vue (CDN) for live search feedback only.
        // The form still submits normally if Vue fails to load.
        if (window.Vue) {
            Vue.createApp({
                delimiters: ['[[', ']]'],
                data: function () { return { searchText: @json($search ?? '') }; },
                computed: {
                    hint: function () {
                        if (!this.searchText) return 'Tip: search by name or email, then press Search.';
                        if (this.searchText.length < 3) return 'Keep typing — ' + this.searchText.length + ' character(s) so far.';
                        return 'Ready to search for “' + this.searchText + '”.';
                    }
                }
            }).mount('#search-app');
        }
    </script>
</body>
</html>
