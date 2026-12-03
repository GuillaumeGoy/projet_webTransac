<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnregistrerPlayerRequest;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $players = Player::with(['team', 'user'])->latest()->paginate(10);

        return view('players.index', compact('players'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $teams = Team::orderBy('name')->get();

        return view('players.create', compact('teams'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EnregistrerPlayerRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $player = Player::create([
            'name' => $data['name'],
            'teams_id' => $data['teams_id'] ?? null,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('players.show', $player)
            ->with('status', 'Joueur créé.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Player $player): View
    {
        $teams = Team::orderBy('name')->get();

        return view('players.show', [
            'player' => $player->load(['team', 'user']),
            'teams' => $teams,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Player $player): View
    {
        $teams = Team::orderBy('name')->get();

        return view('players.edit', compact('player', 'teams'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnregistrerPlayerRequest $request, Player $player): RedirectResponse
    {
        $data = $request->validated();

        $player->update([
            'name' => $data['name'],
            'teams_id' => $data['teams_id'] ?? null,
        ]);

        return redirect()->route('players.show', $player)
            ->with('status', 'Joueur modifié.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Player $player): RedirectResponse
    {
        $player->delete();

        return redirect()->route('players.index')
            ->with('status', 'Joueur supprimé.');
    }

    /**
     * Assign a team to the player.
     */
    public function addTeam(Request $request, Player $player): RedirectResponse
    {
        $data = $request->validate([
            'teams_id' => ['nullable', 'exists:teams,id'],
        ]);

        $player->update([
            'teams_id' => $data['teams_id'] ?? null,
        ]);

        return redirect()->route('players.show', $player)
            ->with('status', 'Equipe du joueur modifiée.');
    }
}
