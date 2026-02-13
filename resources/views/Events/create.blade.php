<div>
    <!-- Let all your things have their places; let each part of your business have its time. - Benjamin Franklin -->
     <div>
    <h1>Créer un Événement</h1>

    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Title:</label>
        <input type="text" name="title" >
        <br><br>

        <label>Description:</label>
        <textarea name="description"></textarea>
        <br><br>

        <label>Date:</label>
        <input type="date" name="date" >
        <br><br>

        <label>Location:</label>
        <input type="text" name="location" >
        <br><br>

        <label>Speakers:</label>
        <select name="speakers[]">
            @foreach($speakers as $speaker)
                <option value="{{ $speaker->id }}">{{ $speaker->name }}</option>
            @endforeach
        </select>
        <br><br>

        <button type="submit">Ajouter</button>
    </form>
</div>

</div>
