<h1>Tournois En Cour ou prochain</h1>
<creation>
    <h2><a href="{{route('tournois.create')}}">Rajouter un tournois</a></h2>

</creation>
@forelse($tournois as $tournoi)
<tournoi>
    <h2><a href="{{route('tournois.show',$tournoi)}}">{{$tournoi->tour_name}}</a></h2>
    <p>Createur du Tournoi: {{$tournoi->user->name}}</p>
</tournoi>
@empty
<p>Aucun Tournoi trouve</p>
@endforelse

{{$tournois->links()}}