<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    /**
     * Display a listing of users (any authenticated API user).
     * Supports ?search= (name/email) and ?per_page= (default 10, max 50).
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search');
        $perPage = min(50, max(1, (int) $request->query('per_page', 10)));

        $query = User::orderByDesc('created_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        return response()->json($query->paginate($perPage));
    }

    /**
     * Store a newly created user (admins only).
     */
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('manage-users');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,user'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $user = User::create($validated);
        Cache::flush();

        return response()->json($user, 201);
    }

    /**
     * Display the specified user (any authenticated API user).
     */
    public function show(User $user): JsonResponse
    {
        return response()->json($user);
    }

    /**
     * Update the specified user (admins only).
     */
    public function update(Request $request, User $user): JsonResponse
    {
        Gate::authorize('manage-users');

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['sometimes', 'nullable', 'string', 'min:8'],
            'role' => ['sometimes', 'required', 'in:admin,user'],
            'status' => ['sometimes', 'required', 'in:active,inactive'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);
        Cache::flush();

        return response()->json($user);
    }

    /**
     * Remove the specified user (admins only).
     */
    public function destroy(User $user): JsonResponse
    {
        Gate::authorize('manage-users');

        $user->delete();
        Cache::flush();

        return response()->json(['message' => 'User deleted.']);
    }
}
