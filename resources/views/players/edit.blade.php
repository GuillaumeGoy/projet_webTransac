@extends('layouts.app')

@section('title', 'Modifier un joueur')

@section('content')
<h1>Modifier un joueur</h1>
<form method="post" action="{{ route('players.update', $player) }}">
    @method('PATCH')
    @include('players._form')
</form>
@endsection
