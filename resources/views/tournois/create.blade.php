<h1>Creer un tournoi</h1>
<form method="post" action="{{ route('tournois.store')}}" enctype="multipart/form-data">
    @include('tournois._form',['tournoi'=> null])
</form>