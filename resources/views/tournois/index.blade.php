@extends('layouts.app')
@section('title', 'Tournois')
@section('index_intro')
<h1>Tournois En Cour ou prochain</h1>
@auth
<creation>
    <h2><a href="{{route('tournois.create')}}">Rajouter un tournois</a></h2>
    <h2><a href="{{route('players.create')}}">Rajouter un joueur</a></h2>
</creation>
@endauth
@endsection

@section('content')
<h1>Tournois Disponible</h1>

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
    <tournoi>
        <h2><a href="{{route('tournois.show',$tournoi)}}">{{$tournoi->tour_name}}</a></h2>
        <p>Createur du Tournoi: {{$tournoi->user->name}}</p>
    </tournoi>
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