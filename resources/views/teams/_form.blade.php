@csrf
<label for="name">Nom de l'equipe</label>
<input id="name" name="name" value="{{ old('name', $team?->name) }}">
@error('name') <p>{{ $message }}</p> @enderror

<label for="tournois_id">Tournoi</label>
<select id="tournois_id" name="tournois_id">
    <option value="">Aucun tournoi</option>
    @foreach ($tournois as $tournoi)
    <option value="{{ $tournoi->id }}" @selected(old('tournois_id', $team?->tournois_id) == $tournoi->id)>{{ $tournoi->tour_name }}</option>
    @endforeach
</select>
@error('tournois_id') <p>{{ $message }}</p> @enderror

<button type="submit">Enregistrer</button>
