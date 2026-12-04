<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Tournoi;
use Illuminate\Contracts\View\View;
use App\Http\Requests\EnregistrerTournoiRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Throwable;

class TournoiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        //
        $tournois = Tournoi::query()
            ->with('user:id,name')
            ->paginate(10);

        if ($request->wantsJson()) {
            return response()->json($tournois);
        }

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


        $data = $request->safe()->except('image');
        $path = $request->file('image')?->store('tournois', 'public');

        try {
            $tournoi = Tournoi::create([
                ...$data,
                'image_path' => $path,
                'user_id' => $request->user()->id,
            ]);
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            throw $exception;
        }


        return redirect()->route('tournois.show', $tournoi)
            ->with('status', 'Tournoi créé.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Request $request, Tournoi $tournoi): View|JsonResponse
    {
        //
        if ($request->wantsJson()) {
            return response()->json(['data' => $tournoi->load('user')]);
        }

        $teams = Team::orderBy('name')->get();

        return view('tournois.show', [
            'tournoi' => $tournoi->load('user'),
            'teams' => $teams,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tournoi $tournoi): View
    {
        Gate::authorize('update', $tournoi);

        return view('tournois.edit', compact('tournoi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnregistrerTournoiRequest $request, Tournoi $tournoi)
    {
        Gate::authorize('update', $tournoi);

        $data = $request->safe()->except('image');
        $newPath = $request->file('image')?->store('tournois', 'public');
        $oldPath = $tournoi->image_path;

        try {
            $tournoi->update([
                ...$data,
                ...($newPath ? ['image_path' => $newPath] : []),
            ]);
        } catch (Throwable $exception) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }
            throw $exception;
        }

        if ($newPath && $oldPath) {
            Storage::disk('public')->delete($oldPath);
        }
        return redirect()->route('tournois.show', $tournoi)
            ->with('status', 'Tournoi updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tournoi $tournoi): RedirectResponse
    {
        Gate::authorize('delete', $tournoi);

        if ($tournoi->image_path) {
            Storage::disk('public')->delete($tournoi->image_path);
        }
        $tournoi->delete();

        return redirect()->route('tournois.index')
            ->with('status', "tournoi supprime");
    }

    /**
     * Assign a team to the tournament.
     */
    public function addTeam(Request $request, Tournoi $tournoi): RedirectResponse
    {
        $data = $request->validate([
            'teams_id' => ['required', 'exists:teams,id'],
        ]);

        Team::whereKey($data['teams_id'])->update([
            'tournois_id' => $tournoi->id,
        ]);

        return redirect()->route('tournois.show', $tournoi)
            ->with('status', 'Equipe ajoutée au tournoi.');
    }

    //Delete image
    public function imageRemove(Tournoi $tournoi)
    {
        Gate::authorize('update', $tournoi);


        $oldPath = $tournoi->image_path;

        try {
            $tournoi->update([
                'image_path' => null
            ]);
        } catch (Throwable $exception) {
            throw $exception;
        }


        Storage::disk('public')->delete($oldPath);
        return redirect()->route('tournois.show', $tournoi)
            ->with('status', 'image removed.');
    }
}
