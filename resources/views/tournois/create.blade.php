<h1>Creer un tournoi</h1>
<form method="post" action="{{ route('tournois.store')}}">
    @include('tournois._form',['tournoi'=> null])
</form>