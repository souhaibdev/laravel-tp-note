<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\User;
use App\Models\Speaker; 
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel; 
use App\Exports\EventsExport;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::all();
        return view('Events.index',['events'=>$events]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        $speakers = Speaker::all(); 
        return view('Events.create',['users'=>$users,'speakers'=>$speakers]);
    }

    public function search(Request $request)
    {
    
        $searchTerm = $request->input('title'); 
        $events = Event::where('title', 'like', '%' . $searchTerm . '%')->get();
        return view('events.index', ['events' => $events]);
    }

    public function generatePdf($id)
    {
    
        $event = Event::with(['speakers','participants'])->find($id);

        $pdf = PDF::loadView('Events.pdf', ['event'=> $event]);
        return $pdf->download('Events.pdf');

        // hadi ila bghit nmchi npage akhra ead n telecharger pdf
        // return $pdf->stream();


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image',
        ]);

        $event = new Event();
        $event->title = $request->title;
        $event->description = $request->description;
        $event->date = $request->date;
        $event->location = $request->location;
        $event->user_id = auth()->id();
        $event->save();

        if ($request->speakers) {
            $event->speakers()->attach($request->speakers);
        }

        return redirect()->route('events.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $event = Event::with(['speakers','participants'])->find($id);
        return view('Events.show',['event'=>$event]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $event = Event::find($id);
        $speakers = Speaker::all();
        $user = User::all();
        return view('Events.edit',['event'=>$event,'user' => $user,'speakers' => $speakers]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
        ]);

        $event = Event::find($id);
        $event->title = $request->title;
        $event->description = $request->description;
        $event->date = $request->date;
        $event->location = $request->location;
        $event->user_id = auth()->id();
        $event->save();

        return redirect()->route('events.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = Event::find($id)->delete();
        return redirect()->route('events.index');
    }

    public function export($id) 
    {
        $event = Event::findOrFail($id);
        return Excel::download(new EventsExport($id), 'events'.$event->id.'.xlsx');
    }
}
