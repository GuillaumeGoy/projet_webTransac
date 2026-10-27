<h1>Modifier un tournoi</h1>
<form method="post" action="{{ route('tournois.update', $tournoi) }}" enctype="multipart/form-data">
    @method('PATCH')
    @include('tournois._form')
</form>