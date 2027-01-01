<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Rules\ValidAddress;

class EventsController extends Controller
{
    public function index(Request $request){
        $events = Event::all();
        $bookability = $request->query('bookability');

        if ($bookability === 'available') {
            $events = $events->filter(fn ($event) => $event->remainingCapacity() > 0 && ($event->status === 'planned' || $event->status === 'postponed'));
        }elseif ($bookability === 'full') {
            $events = $events->filter(fn ($event) => $event->remainingCapacity() <= 0);
        }

        return view('events.index', compact('events'));
    }

    public function create(){
        $event = new Event();
        return view('events.create', compact('event'));
    }

    public function store(Request $request){
        $data = $this->validateData($request);
        Event::create($data);
        return redirect()->route('events.index')->with('message', 'Event has been created successfully');
    }

    public function show(Event $event){
        return view('events.show', compact('event'));
    }

    public function edit(Event $event){
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event){
        $data = $this->validateData($request);
        $event->update($data);
        return redirect()->route('events.index')->with('message', 'Event details have been updated successfully');
    }

    public function destroy(Event $event){
        $event->delete();
        return redirect()->route('events.index')->with('message', 'Event has been deleted successfully');
    }

    private function validateData(Request $request): array{
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => ['bail', 'required', 'string', 'max:255', new ValidAddress],
            'date' => 'required|date',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:planned,postponed,cancelled,held',
        ]);
    }
}
