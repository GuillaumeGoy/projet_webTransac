@extends('layouts.app')

@section('title', 'Creer une equipe')

@section('content')
<h1>Creer une equipe</h1>
<p><a href="{{ route('tournois.index') }}">Retourner a la liste des tournois</a></p>
<form method="post" action="{{ route('teams.store') }}">
    @include('teams._form', ['team' => null])
</form>
@endsection
