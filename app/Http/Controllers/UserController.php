<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private const SORTABLE = ['name', 'email', 'institution', 'created_at'];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', User::class);

        $query = User::query()->with('role')->withCount('publications');

        $search = $request->input('search');
        if (is_string($search) && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('institution', 'like', "%{$search}%");
            });
        }

        $role = $request->input('role');
        if (is_string($role) && in_array($role, [Role::ADMIN, Role::PUBLISHER, Role::USER], true)) {
            $query->whereHas('role', function ($q) use ($role) {
                $q->where('name', $role);
            });
        }

        $sort = $request->input('sort');
        $sort = is_string($sort) && in_array($sort, self::SORTABLE, true) ? $sort : 'name';

        $order = $request->input('order');
        $order = $order === 'desc' ? 'desc' : 'asc';

        $users = $query->orderBy($sort, $order)->paginate(10)->withQueryString();
        $roles = Role::all();

        return view('users.index', [
            'users' => $users,
            'roles' => $roles,
            'search' => is_string($search) ? $search : null,
            'role' => is_string($role) ? $role : null,
            'sort' => $sort,
            'order' => $order,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', User::class);

        $roles = Role::all();

        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', User::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id' => ['required', 'exists:roles,id'],
            'bio' => ['nullable', 'string'],
            'institution' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role_id' => $validated['role_id'],
            'bio' => $validated['bio'] ?? null,
            'institution' => $validated['institution'] ?? null,
        ]);

        return redirect()->route('users.show', $user)
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        Gate::authorize('view', $user);

        $user->load(['role', 'publications'])->loadCount('publications');

        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        Gate::authorize('update', $user);

        $roles = Role::all();

        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role_id' => ['required', 'exists:roles,id'],
            'bio' => ['nullable', 'string'],
            'institution' => ['nullable', 'string', 'max:255'],
        ]);

        $adminRoleId = Role::where('name', Role::ADMIN)->value('id');

        if ($user->isAdmin() && (int) $validated['role_id'] !== (int) $adminRoleId) {
            $adminCount = User::where('role_id', $adminRoleId)->count();

            if ($adminCount <= 1) {
                return back()->withInput()
                    ->with('error', 'Cannot remove the last admin account.');
            }
        }

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'bio' => $validated['bio'] ?? null,
            'institution' => $validated['institution'] ?? null,
        ]);

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()->route('users.show', $user)
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return redirect()->route('users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        Gate::authorize('delete', $user);

        $user->publications()->get()->each->delete();
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Get user suggestions for autocomplete.
     */
    public function suggestions(Request $request)
    {
        Gate::authorize('viewAny', User::class);

        $query = $request->query('query');

        if (! is_string($query)) {
            return response()->json([]);
        }

        $query = trim($query);

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        $suggestions = User::query()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->orWhere('institution', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'name', 'email', 'institution'])
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'text' => $item->name,
                    'email' => $item->email,
                    'institution' => $item->institution,
                ];
            });

        return response()->json($suggestions);
    }
}
