@extends('layouts.app')

@section('content')
<h1>Mon compte : {{ $user->name }}</h1>
@forelse ($tournois as $tournoi)
<p>{{ $tournoi->tour_name }}</p>
@empty
<p>Aucun article.</p>
@endforelse
@endsection