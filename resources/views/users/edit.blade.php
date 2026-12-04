<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit User — Business Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.dark-mode-script')
</head>
<body class="bg-stone-50 dark:bg-stone-900 font-sans text-stone-900 dark:text-stone-100 min-h-screen p-4 sm:p-6 lg:p-10">
    <div id="form-app" class="mx-auto max-w-xl rounded-xl border border-stone-200 dark:border-stone-700 bg-white dark:bg-stone-800 p-6 shadow-sm sm:p-8">
        <div class="flex justify-end">@include('partials.dark-mode-toggle')</div>
        <h1 class="text-2xl font-bold">Edit User</h1>
        <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">Week 2 — Business Dashboard. Editing {{ $user->name }}.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg bg-red-100 dark:bg-red-900 px-4 py-3 text-sm text-red-800 dark:text-red-200">
                <strong>Please fix these errors:</strong>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/users/{{ $user->id }}" class="mt-4">
            @csrf
            @method('PUT')
            <label for="name" class="mt-4 block text-sm font-semibold">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-stone-600 dark:bg-stone-800 dark:text-stone-100 focus:outline-none focus:ring-1 focus:ring-red-600 {{ $errors->has('name') ? 'border-red-500' : 'border-stone-300' }}">
            @error('name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror

            <label for="email" class="mt-4 block text-sm font-semibold">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-stone-600 dark:bg-stone-800 dark:text-stone-100 focus:outline-none focus:ring-1 focus:ring-red-600 {{ $errors->has('email') ? 'border-red-500' : 'border-stone-300' }}">
            <p id="email-hint" class="mt-1 text-xs text-stone-500 dark:text-stone-400">We will check this email is unique when you submit.</p>
            @error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror

            <label for="password" class="mt-4 block text-sm font-semibold">Password (leave blank to keep current)</label>
            <input id="password" name="password" type="password" class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-stone-600 dark:bg-stone-800 dark:text-stone-100 focus:outline-none focus:ring-1 focus:ring-red-600 {{ $errors->has('password') ? 'border-red-500' : 'border-stone-300' }}">
            <p id="password-hint" data-empty-hint="Leave blank to keep the current password." class="mt-1 text-xs text-stone-500 dark:text-stone-400">Leave blank to keep the current password.</p>
            <div class="mt-1 h-1.5 w-full rounded bg-stone-200 dark:bg-stone-700"><div id="strength-bar" class="h-1.5 rounded bg-red-600" style="width: 0%"></div></div>
            @error('password')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror

            <label for="role" class="mt-4 block text-sm font-semibold">Role</label>
            <select id="role" name="role" class="mt-1 w-full rounded-lg border border-stone-300 dark:border-stone-600 dark:bg-stone-800 dark:text-stone-100 px-3 py-2 text-sm">
                <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>user</option>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>admin</option>
            </select>

            <label for="status" class="mt-4 block text-sm font-semibold">Status</label>
            <select id="status" name="status" class="mt-1 w-full rounded-lg border border-stone-300 dark:border-stone-600 dark:bg-stone-800 dark:text-stone-100 px-3 py-2 text-sm">
                <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>active</option>
                <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>inactive</option>
            </select>

            <button type="submit" class="mt-6 w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 sm:w-auto">Update user</button>
        </form>
        <p class="mt-6 text-sm"><a href="/users" class="text-red-600 hover:underline">← Back to users</a></p>
    </div>
    {{-- Live form feedback now lives in resources/js/app.js (plain JS, no Vue/CDN). --}}
</body>
</html>
