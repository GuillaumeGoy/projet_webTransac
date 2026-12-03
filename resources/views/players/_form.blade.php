@csrf
<label for="name">Nom du joueur</label>
<input id="name" name="name" value="{{ old('name', $player?->name) }}">
@error('name') <p>{{ $message }}</p> @enderror

<label for="teams_id">Equipe</label>
<select id="teams_id" name="teams_id">
    <option value="">Aucune equipe</option>
    @foreach ($teams as $team)
    <option value="{{ $team->id }}" @selected(old('teams_id', $player?->teams_id) == $team->id)>{{ $team->name }}</option>
    @endforeach
</select>
@error('teams_id') <p>{{ $message }}</p> @enderror

<button type="submit">Enregistrer</button>
