<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event PDF</title>
</head>
<body>
    <h1>{{ $event->title }}</h1>
    <p>Description: {{ $event->description }}</p>
    <p>Date: {{ $event->date }}</p>
    <p>Location: {{ $event->location }}</p>

    <h3>Speakers:</h3>
    <ul>
        @foreach($event->speakers as $speaker)
            <li>{{ $speaker->name }} - Topic: {{ $speaker->pivot->topic ?? 'N/A' }}</li>
        @endforeach
    </ul>

    <h3>Participants:</h3>
    <ul>
        @foreach($event->participants as $participant)
            <li>{{ $participant->first_name }} {{ $participant->last_name }} - {{ $participant->email }}</li>
        @endforeach
    </ul>
</body>
</html>
