@extends('layouts.app')
@section('title', 'Tournois')
@section('index_intro')
<h1>Tournois En Cour ou prochain</h1>
<creation>
    <h2><a href="{{route('tournois.create')}}">Rajouter un tournois</a></h2>

</creation>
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
@endsection

@section('all_index')
@forelse($tournois as $tournoi)
<tournoi>
    <h2><a href="{{route('tournois.show',$tournoi)}}">{{$tournoi->tour_name}}</a></h2>
    <p>Createur du Tournoi: {{$tournoi->user->name}}</p>
</tournoi>
@empty
<p>Aucun Tournoi trouve</p>
@endforelse

{{$tournois->links()}}
@endsection
@push('scripts')
<script src="{{ asset('js/recherche.js') }}" defer></script>
@endpush