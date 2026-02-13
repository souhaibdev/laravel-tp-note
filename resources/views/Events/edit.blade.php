<div>
    <!-- He who is contented is rich. - Laozi -->
     <div>
    <h1>Modifier l'Événement</h1>

    <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Title:</label>
        <input type="text" name="title" value="{{$event->title}}">
        <br><br>

        <label>Description:</label>
        <textarea name="description">{{ old('description', $event->description) }}</textarea>
        <br><br>
        <label>Date:</label>
        <input type="date" name="date" value="{{$event->date}}">
        <br><br>

        <label>Location:</label>
        <input type="text" name="location" value="{{$event->location}}">
        <br><br>
        <label>Speakers:</label>
        <select name="speakers[]" multiple>
            @foreach($speakers as $speaker)
                <option value="{{ $speaker->id }}" 
                    {{ $event->speakers->contains($speaker->id) ? 'selected' : '' }}>
                    {{ $speaker->name }}
                </option>
            @endforeach
        </select>
        <br><br>

        <button type="submit">Modifier</button>
    </form>
</div>

</div>
