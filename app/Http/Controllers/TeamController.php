<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnregistrerTeamRequest;
use App\Models\Player;
use App\Models\Team;
use App\Models\Tournoi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $teams = Team::with('tournoi')->latest()->paginate(10);

        return view('teams.index', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $tournois = Tournoi::orderBy('tour_name')->get();

        return view('teams.create', compact('tournois'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EnregistrerTeamRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $team = Team::create([
            'name' => $data['name'],
            'tournois_id' => $data['tournois_id'] ?? null,
        ]);

        return redirect()->route('teams.show', $team)
            ->with('status', 'Equipe créée.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team): View
    {
        $players = Player::with('user')->get();

        return view('teams.show', [
            'team' => $team->load(['tournoi', 'players']),
            'players' => $players,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team): View
    {
        $tournois = Tournoi::orderBy('tour_name')->get();

        return view('teams.edit', compact('team', 'tournois'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnregistrerTeamRequest $request, Team $team): RedirectResponse
    {
        $data = $request->validated();

        $team->update([
            'name' => $data['name'],
            'tournois_id' => $data['tournois_id'] ?? null,
        ]);

        return redirect()->route('teams.show', $team)
            ->with('status', 'Equipe modifiée.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team): RedirectResponse
    {
        $team->delete();

        return redirect()->route('teams.index')
            ->with('status', 'Equipe supprimée.');
    }

    /**
     * Assign a player to the team.
     */
    public function addPlayer(Request $request, Team $team): RedirectResponse
    {
        $data = $request->validate([
            'players_id' => ['required', 'exists:players,id'],
        ]);

        Player::whereKey($data['players_id'])->update([
            'teams_id' => $team->id,
        ]);

        return redirect()->route('teams.show', $team)
            ->with('status', 'Joueur ajouté à l\'équipe.');
    }
}
