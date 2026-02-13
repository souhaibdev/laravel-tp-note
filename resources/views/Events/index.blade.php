<div>
    <!-- Very little is needed to make a happy life. - Marcus Aurelius -->
    <div>

    @if (Route::has('login'))
                <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right">
                    @auth
                       <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                <button type="submit">
                                    {{ __('Log Out') }}
                                </button>
                            </form>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log in</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Register</a>
                        @endif
                    @endauth
                </div>
            @endif
    <h1>Liste des Événements</h1>
    <br><br>
    <form action="{{ route('events.search') }}" method="GET">
        @csrf 
        <input type="text" name="title" placeholder="Recherche par titre">
        <button type="submit">Recherche</button>
    </form>

    <br><br>
    <a href="{{ route('events.create') }}">Ajouter un événement</a>

    <table border="1">
        <tr>
            <th>Title</th>
            <th>Date</th>
            <th>Location</th>
            <th>Actions</th>
        </tr>

        @foreach($events as $event)
        <tr>
            <td>{{ $event->title }}</td>
            <td>{{ $event->date }}</td>
            <td>{{ $event->location }}</td>
            <td>
                <a href="{{ route('events.show', $event->id) }}">Details</a>
                <a href="{{ route('events.edit', $event->id) }}">Modifier</a>
                <form action="{{ route('events.destroy', $event->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
 
</div>
