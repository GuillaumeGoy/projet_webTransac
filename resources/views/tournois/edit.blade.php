<h1>Modifier un tournoi</h1>
<form method="post" action="{{ route('tournois.update', $tournoi) }}">
    @method('PATCH')
    @include('tournois._form')
</form>