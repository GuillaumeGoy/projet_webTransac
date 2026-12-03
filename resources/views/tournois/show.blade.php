<temp_bar>
    <p><a href="{{route('tournois.index')}}">Retourner a la liste des tournois</a></p>
</temp_bar>
<tournoi>
    <h1>{{$tournoi->tour_name}}</h1>
    <p> Createur/Sponsor du tournoi: {{$tournoi->user->name}}</p>
    <p>Location : {{ $tournoi->location_name}}</p>
</tournoi>

@if ($tournoi->image_path)
@if ($tournoi->image_path)
<img src="{{ Storage::disk('public')->url($tournoi->image_path) }}" alt="{{ $tournoi->tour_name }}">

<form method="POST" action="{{ route('tournois.imageRemove', $tournoi) }}">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('Are you sure you want to delete this image?')">🗑️</button>
</form>
@endif

@endif

<h2>Teams</h2>
@forelse($tournoi->teams as $team)
<tournoi>
    <h3>{{$team->name}}</h3>

</tournoi>
@empty
<p>Aucune equipe rajoute.</p>
@endforelse

<h2>Ajouter une equipe</h2>
<form method="post" action="{{ route('tournois.addTeam', $tournoi) }}">
    @csrf
    <label for="teams_id">Equipe</label>
    <select id="teams_id" name="teams_id">
        @foreach ($teams as $team)
        <option value="{{ $team->id }}">{{ $team->name }}</option>
        @endforeach
    </select>
    <button type="submit">Ajouter</button>
</form>

@can('update',$tournoi)
<p><a href=" {{route('tournois.edit', $tournoi)}}">Edit tournois</a></p>

<p><a href="{{ route('tournois.edit', $tournoi) }}">Modifier</a></p>
@endcan
@can('delete',$tournoi)
<form method="post" action="{{ route('tournois.destroy', $tournoi) }}">
    @csrf
    @method('DELETE')
    <button type="submit">Supprimer</button>
</form>
@endcan