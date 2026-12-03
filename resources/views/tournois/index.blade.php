@extends('layouts.app')
@section('title', 'Tournois')
@section('index_intro')
<h1>Tournois En Cour ou prochain</h1>
<nav class="actions">
    <a class="button" href="{{ route('players.index') }}">Voir les joueurs</a>
    <a class="button" href="{{ route('teams.index') }}">Voir les equipes</a>
    @auth
    <a class="button" href="{{route('tournois.create')}}">Rajouter un tournois</a>
    <a class="button" href="{{route('players.create')}}">Rajouter un joueur</a>
    @endauth
</nav>
@endsection

@section('content')
<label for="search">{{ __('interface.search') }}</label>
<input id="search" type="search" autocomplete="off"
    data-search-url="{{ route('recherche.tournois') }}"
    data-searching="{{ __('interface.searching') }}"
    data-empty="{{ __('interface.no_results') }}"
    data-count="{{ __('interface.results') }}"
    data-error="{{ __('interface.search_error') }}">
<p id="search-status" role="status" aria-live="polite"></p>

<ul id="search-results"></ul>

<div id="all-index-container">
    @forelse($tournois as $tournoi)
    <article>
        <h2><a href="{{route('tournois.show',$tournoi)}}">{{$tournoi->tour_name}}</a></h2>
        <p>Createur du Tournoi: {{$tournoi->user->name}}</p>
    </article>
    @empty
    <p>Aucun Tournoi trouve</p>
    @endforelse

    {{$tournois->links()}}
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/recherche.js') }}" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search');
        const searchResults = document.getElementById('search-results');
        const allIndex = document.getElementById('all-index-container');

        function toggleViews() {
            if (searchInput.value.trim() === '') {
                searchResults.style.display = 'none';
                allIndex.style.display = 'block';
            } else {
                searchResults.style.display = 'block';
                allIndex.style.display = 'none';
            }
        }

        searchInput.addEventListener('input', toggleViews);
        toggleViews();
    });
</script>
@endpush
