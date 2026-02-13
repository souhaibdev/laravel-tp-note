<?php

namespace App\Exports;

use App\Models\Event;
use Maatwebsite\Excel\Concerns\FromCollection;

class EventsExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($eventId)
    {
        $this->eventId = $eventId;
    }
    
    public function collection()
    {
        $event = Event::with('participants')->find($this->eventId);

        if (!$event) {
            return collect([
                ['First Name' => 'Aucun participant', 'Last Name' => '', 'Email' => '', 'Phone' => '']
            ]);
        }

        
        return $event->participants->map(function($participant){
            return [
                'First Name' => $participant->first_name,
                'Last Name' => $participant->last_name,
                'Email' => $participant->email,
                'Phone' => $participant->phone,
            ];
        });
    }

    public function headings(): array
    {
        return ['First Name', 'Last Name', 'Email', 'Phone'];
    }
}
