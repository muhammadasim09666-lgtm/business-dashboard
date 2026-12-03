<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Exports\UsersExport;
use App\Services\UserInsights;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $query = User::orderByDesc('created_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        // Day 13: cache the paginated list for 60s, keyed by search + page.
        // NOTE: caching the LengthAwarePaginator object itself breaks on this
        // database cache driver (unserialize: incomplete paginator object),
        // so cache plain array data and rebuild the paginator from it.
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 5;
        $cacheKey = 'users.list.'.md5(($search ?? '').'|'.$page);
        $cached = Cache::remember($cacheKey, 60, function () use ($query, $page, $perPage) {
            $total = (clone $query)->count();
            $items = (clone $query)->skip(($page - 1) * $perPage)->take($perPage)->get();

            return ['total' => $total, 'items' => $items->toArray()];
        });
        $users = new LengthAwarePaginator(
            User::hydrate($cached['items']),
            $cached['total'],
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Day 10: real counts for stat cards and charts (cached 60s, see Day 13).
        $stats = Cache::remember('users.stats', 60, function () {
            return [
                'total' => User::count(),
                'active' => User::where('status', 'active')->count(),
                'admin' => User::where('role', 'admin')->count(),
            ];
        });

        $charts = Cache::remember('users.charts', 60, function () {
            $byMonth = User::selectRaw("strftime('%Y-%m', created_at) as month, COUNT(*) as total")
                ->groupBy('month')->orderBy('month')->get();
            $byRole = User::selectRaw('role, COUNT(*) as total')
                ->groupBy('role')->orderBy('role')->get();

            return [
                'months' => $byMonth->pluck('month')->all(),
                'monthTotals' => $byMonth->pluck('total')->all(),
                'roles' => $byRole->pluck('role')->all(),
                'roleTotals' => $byRole->pluck('total')->all(),
            ];
        });

        return view('users.index', [
            'users' => $users,
            'search' => $search,
            'stats' => $stats,
            'charts' => $charts,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('manage-users');

        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('manage-users');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,user'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        User::create($validated);
        Cache::flush();

        return redirect('/users')->with('success', 'User created successfully.');
    }

    public function edit(User $user): View
    {
        Gate::authorize('manage-users');

        return view('users.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('manage-users');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'in:admin,user'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);
        Cache::flush();

        return redirect('/users')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('manage-users');

        $user->delete();
        Cache::flush();

        return redirect('/users')->with('success', 'User deleted successfully.');
    }

    // Days 19-20: "Ask your data" — any logged-in user may ask (read-only).
    // Returns JSON for API-style requests, otherwise redirects back with
    // the answer in the session so the box on /users can show it.
    public function ask(Request $request, UserInsights $insights): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:500'],
        ]);

        $result = $insights->ask($validated['question']);

        if ($request->expectsJson()) {
            return response()->json([
                'question' => $validated['question'],
                'answer' => $result['answer'],
                'mode' => $result['mode'],
            ]);
        }

        return back()->with('ai_question', $validated['question'])
            ->with('ai_answer', $result['answer'])
            ->with('ai_mode', $result['mode']);
    }

    // Day 18: Excel export (admins only) — a real .xlsx via maatwebsite/excel.
    public function export(): BinaryFileResponse
    {
        Gate::authorize('manage-users');

        return Excel::download(new UsersExport, 'users.xlsx');
    }

    // Day 17: CSV import (admins only).
    public function importForm(): View
    {
        Gate::authorize('manage-users');

        return view('users.import');
    }

    public function import(Request $request): RedirectResponse
    {
        Gate::authorize('manage-users');

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return back()->with('import_errors', [['row' => 0, 'message' => 'Could not read the uploaded file.']]);
        }

        // Header row: name,email,role,status (role/status optional).
        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);

            return back()->with('import_errors', [['row' => 0, 'message' => 'The file is empty.']]);
        }
        $header = array_map(fn ($h) => strtolower(trim((string) $h, " \t\n\r\0\x0B\xEF\xBB\xBF")), $header);
        if (!in_array('name', $header, true) || !in_array('email', $header, true)) {
            fclose($handle);

            return back()->with('import_errors', [['row' => 1, 'message' => 'The header row must include at least name and email columns.']]);
        }
        $colIndex = array_flip($header);

        $imported = 0;
        $errors = [];
        $seenEmails = [];
        $rowNumber = 1;
        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;
            if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue; // Skip blank lines.
            }
            $data = [
                'name' => trim((string) ($row[$colIndex['name']] ?? '')),
                'email' => trim((string) ($row[$colIndex['email']] ?? '')),
                'role' => trim((string) ($row[$colIndex['role']] ?? 'user')) ?: 'user',
                'status' => trim((string) ($row[$colIndex['status']] ?? 'active')) ?: 'active',
            ];

            $validator = Validator::make($data, [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'role' => ['required', 'in:admin,user'],
                'status' => ['required', 'in:active,inactive'],
            ]);

            if (in_array(strtolower($data['email']), $seenEmails, true)) {
                $errors[] = ['row' => $rowNumber, 'message' => "Email {$data['email']} appears twice in this file."];
                continue;
            }
            $seenEmails[] = strtolower($data['email']);

            if ($validator->fails()) {
                $errors[] = ['row' => $rowNumber, 'message' => implode('; ', $validator->errors()->all())];
                continue;
            }

            User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => $data['role'],
                'status' => $data['status'],
            ]);
            $imported++;
        }
        fclose($handle);
        Cache::flush();

        return back()->with('imported', $imported)
            ->with('skipped', count($errors))
            ->with('import_errors', $errors);
    }
}
