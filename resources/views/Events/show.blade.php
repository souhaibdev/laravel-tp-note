<div>
    <!-- Happiness is not something readymade. It comes from your own actions. - Dalai Lama -->
     <div>
    <!-- He who is contented is rich. - Laozi -->
    <h1>{{ $event->title }}</h1>

    <p><strong>Description:</strong> {{ $event->description }}</p>
    <p><strong>Date:</strong> {{ $event->date }}</p>
    <p><strong>Lieu:</strong> {{ $event->location }}</p>

    <h3>Speakers</h3>
    <ul>
        @foreach($event->speakers as $speaker)
            <li>{{ $speaker->name }} ({{ $speaker->email }})</li>
        @endforeach
    </ul>

    <h3>Participants</h3>
    <ul>
        @foreach($event->participants as $participant)
            <li>{{ $participant->first_name }} {{ $participant->last_name }}</li>
        @endforeach
    </ul>

    <a href="{{ route('events.index') }}">Retour</a>

    <a href="{{ route('events.pdf', $event->id) }}">generer PDF</a>
    <a href="{{ route('events.participants.export', $event->id) }}" class="btn btn-success">Exporter fichier Excel</a>
    <br>
    

    </div>

</div>
