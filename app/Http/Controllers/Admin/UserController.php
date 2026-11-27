<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Список пользователей.
     * ?status=active  — активные (по умолчанию)
     * ?status=deleted — удалённые (мягко удалённые, можно восстановить)
     * ?status=all     — все
     */
    public function index(Request $request)
    {
        $status = $request->input('status', 'active');

        $users = User::query()
            ->when($status === 'deleted', fn ($q) => $q->onlyTrashed())
            ->when($status === 'all', fn ($q) => $q->withTrashed())
            ->with('gender')
            ->withCount(['reviews', 'ratings'])
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'status' => $status,
            'deletedCount' => User::onlyTrashed()->count(),
        ]);
    }

    /**
     * Удаление пользователя (мягкое удаление).
     */
    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'Пользователь «'.$user->fio.'» удалён');
    }

    /**
     * Восстановление удалённого пользователя.
     */
    public function restore(int $id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return back()->with('success', 'Пользователь «'.$user->fio.'» восстановлен');
    }
}
