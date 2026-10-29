<?php

namespace App\Http\Controllers;

use App\Models\Tournoi;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RechercheTournoiController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:50'],
        ]);

        $tournois = Tournoi::query()
            ->where('tour_name', 'like', '%' . $data['q'] . '%')
            ->orderBy('tour_name')
            ->limit(8)
            ->get(['id', 'tour_name']);

        return response()->json([
            'data' => $tournois->map(fn(Tournoi $tournoi) => [
                'id' => $tournoi->id,
                'label' => $tournoi->tour_name,
                'url' => route('tournois.show', $tournoi),
            ]),
        ]);
    }
}
