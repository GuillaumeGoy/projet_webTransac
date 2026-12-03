@extends('layouts.app')

@section('title', 'Modifier une equipe')

@section('content')
<h1>Modifier une equipe</h1>
<form method="post" action="{{ route('teams.update', $team) }}">
    @method('PATCH')
    @include('teams._form')
</form>
@endsection
