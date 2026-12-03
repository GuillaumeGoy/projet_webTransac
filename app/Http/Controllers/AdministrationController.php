<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use App\Models\Tournoi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdministrationController extends Controller
{
    /**
     * Display the administration page.
     */
    public function index(): View
    {
        $users = User::orderBy('name')->paginate(15);

        return view('administration.index', [
            'users' => $users,
            'counts' => [
                'users' => User::count(),
                'tournois' => Tournoi::count(),
                'teams' => Team::count(),
                'players' => Player::count(),
            ],
        ]);
    }

    /**
     * Change the role of a user.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in([User::ROLE_MEMBER, User::ROLE_MOD])],
        ]);

        $user->update(['role' => $data['role']]);

        return redirect()->route('admin.index')
            ->with('status', 'Rôle de ' . $user->name . ' modifié.');
    }
}
