@csrf
<label for="tour_name">Nom Tournoi</label>
<input id="tour_name" name="tour_name" value="{{ old('tour_name',$tournoi?->tour_name)}}">
@error('tour_name') <p>{{ $message }}</p> @enderror

<label for="location_name">Location de tournoi</label>
<input id="location_name" name="location_name" value="{{old('location_name',$tournoi?->location_name)}}">
@error('tour_name') <p>{{ $message }}</p> @enderror

<label for="image">Image</label>
<input id="image" name="image" type="file"
    accept="image/jpeg,image/png,image/webp">

<button type="submit">Enregistrer</button>