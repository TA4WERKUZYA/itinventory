<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Office;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('offices')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $offices = Office::where('is_active', true)->get();
        return view('admin.users.create', compact('offices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'login' => ['required', 'string', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols()],
            'role' => ['required', 'in:admin,user'],
            'offices' => ['required_if:role,user', 'array'],
            'offices.*' => ['exists:offices,id'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'login' => $validated['login'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => true,
            'created_by' => auth()->id(),
        ]);

        if ($validated['role'] === 'user' && isset($validated['offices'])) {
            $user->offices()->sync($validated['offices']);
            // Профили больше не создаем
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Пользователь успешно создан.');
    }
    public function edit(User $user)
    {
        $offices = Office::where('is_active', true)->get();
        $userOffices = $user->offices->pluck('id')->toArray();
        return view('admin.users.edit', compact('user', 'offices', 'userOffices'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'login' => ['required', 'string', 'max:255', 'unique:users,login,' . $user->id],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:admin,user'],
            'is_active' => ['boolean'],
            'offices' => ['required_if:role,user', 'array'],
            'offices.*' => ['exists:offices,id'],
        ]);

        // Запрещаем снятие роли admin с самого себя
        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return back()->with('error', 'Вы не можете снять с себя права администратора.');
        }

        $user->update([
            'name' => $validated['name'],
            'login' => $validated['login'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $validated['is_active'] ?? false,
        ]);

        if ($validated['role'] === 'user') {
            $user->offices()->sync($validated['offices']);
        } else {
            $user->offices()->detach();
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Пользователь успешно обновлен.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Вы не можете удалить свою учетную запись.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Пользователь успешно удален.');
    }
}