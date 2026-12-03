<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Import Users — Business Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.dark-mode-script')
</head>
<body class="bg-stone-50 dark:bg-stone-900 font-sans text-stone-900 dark:text-stone-100 min-h-screen p-4 sm:p-6 lg:p-10">
    <div class="mx-auto max-w-2xl">
        <div class="rounded-xl border border-stone-200 dark:border-stone-700 bg-white dark:bg-stone-800 p-6 shadow-sm sm:p-8">
            <div class="flex justify-end">@include('partials.dark-mode-toggle')</div>
            <h1 class="text-2xl font-bold sm:text-3xl">Import Users</h1>
            <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">Day 17 — Business Dashboard. Upload a .csv file with columns: <code class="rounded bg-stone-100 dark:bg-stone-700 dark:text-stone-200 px-1">name,email,role,status</code>. Role must be admin or user, status must be active or inactive. Rows that fail validation are skipped and listed below — the good rows are still imported.</p>
            <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">Imported users get the default password <code class="rounded bg-stone-100 dark:bg-stone-700 dark:text-stone-200 px-1">password</code> — tell them to change it after their first login.</p>

            @if (session('imported') !== null)
                <div class="mt-4 rounded-lg bg-green-100 dark:bg-green-900 px-4 py-3 text-sm text-green-800 dark:text-green-200">
                    Imported {{ session('imported') }} user(s), skipped {{ session('skipped') }} row(s).
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-lg bg-red-100 dark:bg-red-900 px-4 py-3 text-sm text-red-800 dark:text-red-200">
                    <strong>Please fix these errors:</strong>
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('import_errors'))
                <div class="mt-4 rounded-lg border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-950 px-4 py-3 text-sm">
                    <strong class="text-red-800">Skipped rows:</strong>
                    <ul class="mt-1 list-disc pl-5 text-red-700">
                        @foreach (session('import_errors') as $err)
                            <li>Row {{ $err['row'] }}: {{ $err['message'] }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/users/import" enctype="multipart/form-data" class="mt-6">
                @csrf
                <label for="file" class="block text-sm font-semibold">CSV file</label>
                <input id="file" name="file" type="file" accept=".csv,text/csv" required class="mt-2 w-full rounded-lg border border-stone-300 dark:border-stone-600 dark:bg-stone-800 dark:text-stone-100 px-3 py-2 text-sm">
                <p class="mt-2 text-xs text-stone-500 dark:text-stone-400">Example: <code class="rounded bg-stone-100 dark:bg-stone-700 dark:text-stone-200 px-1">name,email,role,status</code> then <code class="rounded bg-stone-100 dark:bg-stone-700 dark:text-stone-200 px-1">Ayesha Khan,ayesha@example.com,user,active</code></p>
                <button type="submit" class="mt-4 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">Import users</button>
            </form>
            <p class="mt-6 text-sm"><a href="/users" class="text-red-600 hover:underline">← Back to users</a></p>
        </div>
    </div>
</body>
</html>
