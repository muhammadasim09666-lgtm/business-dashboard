<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Import Users — Business Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 font-sans text-stone-900 min-h-screen p-4 sm:p-6 lg:p-10">
    <div class="mx-auto max-w-2xl">
        <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-bold sm:text-3xl">Import Users</h1>
            <p class="mt-1 text-sm text-stone-500">Day 17 — Business Dashboard. Upload a .csv file with columns: <code class="rounded bg-stone-100 px-1">name,email,role,status</code>. Role must be admin or user, status must be active or inactive. Rows that fail validation are skipped and listed below — the good rows are still imported.</p>
            <p class="mt-1 text-sm text-stone-500">Imported users get the default password <code class="rounded bg-stone-100 px-1">password</code> — tell them to change it after their first login.</p>

            @if (session('imported') !== null)
                <div class="mt-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">
                    Imported {{ session('imported') }} user(s), skipped {{ session('skipped') }} row(s).
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800">
                    <strong>Please fix these errors:</strong>
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('import_errors'))
                <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm">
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
                <input id="file" name="file" type="file" accept=".csv,text/csv" required class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                <p class="mt-2 text-xs text-stone-500">Example: <code class="rounded bg-stone-100 px-1">name,email,role,status</code> then <code class="rounded bg-stone-100 px-1">Ayesha Khan,ayesha@example.com,user,active</code></p>
                <button type="submit" class="mt-4 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">Import users</button>
            </form>
            <p class="mt-6 text-sm"><a href="/users" class="text-red-600 hover:underline">← Back to users</a></p>
        </div>
    </div>
</body>
</html>
