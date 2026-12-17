<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', '');
        $users = User::query()
            ->with('role')
            ->when($q !== '', fn ($query) => $query->where(function ($inner) use ($q) {
                $inner->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%");
            }))
            ->when($role !== '', fn ($query) => $query->whereHas('role', fn ($inner) => $inner->where('slug', $role)))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('backend.users.index', [
            'users' => $users,
            'roles' => Role::query()->orderBy('name')->get(),
            'q' => $q,
            'role' => $role,
            'deleting' => $request->filled('delete') ? User::query()->find($request->integer('delete')) : null,
        ]);
    }

    public function create(): View
    {
        return view('backend.users.form', [
            'staffUser' => new User,
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, true);
        User::query()->create($data);

        return redirect()->route('admin.users.index')->with('toast', $data['name'].' was saved');
    }

    public function edit(User $user): View
    {
        return view('backend.users.form', [
            'staffUser' => $user,
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, false, $user);
        $password = $data['password'] ?? null;
        unset($data['password']);
        if (is_string($password) && $password !== '') {
            $data['password'] = $password;
        }
        $user->update($data);
        if ($password !== '' && $request->user()->is($user)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/admin/login')->with('status', 'Password changed. Sign in again.');
        }

        return redirect()->route('admin.users.index')->with('toast', $user->name.' was saved');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return redirect()->route('admin.users.index')->with('toast', 'You cannot delete the account you are using.');
        }
        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')->with('toast', $name.' was deleted');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, bool $creating, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'nid' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:240'],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => [$creating ? 'required' : 'nullable', 'string', 'min:8'],
        ]);
    }
}
