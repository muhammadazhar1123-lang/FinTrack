<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function destroy(User $user)
    {
        // Admin tidak boleh menghapus akunnya sendiri.
        abort_if($user->id === Auth::id(), 403);

        // Hanya akun user yang boleh dihapus melalui halaman ini.
        abort_unless($user->role === 'user', 403);

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
