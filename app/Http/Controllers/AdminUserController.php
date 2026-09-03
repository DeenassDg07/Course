<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::withCount(['courses', 'taughtCourses'])->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['admin', 'instructor', 'student'])],
        ]);

        if ($user->is(auth()->user()) && $data['role'] !== 'admin') {
            return back()->with('error', 'Нельзя снять роль администратора со своей учётной записи.');
        }

        $user->update($data);

        return back()->with('success', 'Роль пользователя обновлена.');
    }

    public function destroy(User $user)
    {
        if ($user->is(auth()->user())) {
            return back()->with('error', 'Нельзя удалить свою учётную запись.');
        }

        $user->delete();

        return back()->with('success', 'Пользователь удалён.');
    }
}
