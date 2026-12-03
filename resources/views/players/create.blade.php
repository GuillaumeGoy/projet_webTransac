@extends('layouts.app')

@section('title', 'Creer un joueur')

@section('content')
<h1>Creer un joueur</h1>
<p><a href="{{ route('tournois.index') }}">Retourner a la liste des tournois</a></p>
<form method="post" action="{{ route('players.store') }}">
    @include('players._form', ['player' => null])
</form>
@endsection
