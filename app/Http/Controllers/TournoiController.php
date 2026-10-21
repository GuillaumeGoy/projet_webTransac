<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tournoi;
use App\Models\User;
use Illuminate\Contracts\View\View;
use App\Http\Requests\EnregistrerTournoiRequest;
use Illuminate\Http\RedirectResponse;

class TournoiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        //
        $tournois = Tournoi::query()
            ->with('user:id,name')
            ->paginate(10);

        return view('tournois.index', compact('tournois'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        //
        return view('tournois.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(EnregistrerTournoiRequest $request): RedirectResponse
    {
        $user = User::query()->firstOrFail();

        $tournoi = Tournoi::create([
            ...$request->validated(),
            'user_id' => $user->id,
        ]);

        return redirect()->route('tournois.show', $tournoi)
            ->with('status', 'Tournoi créé.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Tournoi $tournoi): View
    {
        //
        return view('tournois.show', [
            'tournoi' => $tournoi->load('user'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tournoi $tournoi): View
    {
        //
        return view('tournois.edit', compact('tournoi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnregistrerTournoiRequest $request, Tournoi $tournoi): RedirectResponse
    {
        //
        $tournoi->update($request->validated());

        return redirect()->route('tournois.show', $tournoi)
            ->with('status', 'Tournoi Modifie.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tournoi $tournoi): RedirectResponse
    {
        //
        $tournoi->delete();

        return redirect()->route('tournois.index')
            ->with('status', "tournoi supprime");
    }
}
