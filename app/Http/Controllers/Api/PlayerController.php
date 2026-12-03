<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerPlayerApiRequest;
use App\Http\Resources\PlayerResource;
use App\Models\Player;
use Illuminate\Http\Request;
use Throwable;

class PlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $players = Player::query()
            ->paginate(10);

        return PlayerResource::collection($players);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EnregistrerPlayerApiRequest $request)
    {
        $data = $request->safe();

        try {
            $player = $request->user()->players()->create([
                ...$data,

            ]);
        } catch (Throwable $exception) {
            throw $exception;
        }

        return (new PlayerResource($player->load('user:id,name')))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Player $player): PlayerResource
    {
        abort_if(!$player->name, 404);

        return new PlayerResource($player->load('user:id,name'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
