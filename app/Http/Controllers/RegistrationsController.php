<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationsController extends Controller
{
    public function index(Request $request){
        $registrations = Registration::with(['guest', 'event'])
            ->when($request->query('event'), fn ($query, $title) =>
            $query->whereHas('event', fn ($q) => $q->where('title', 'like', "%{$title}%")))
            ->when($request->query('guest'), fn ($query, $name) =>
            $query->whereHas('guest', fn ($q) => $q->where('name', 'like', "%{$name}%")))
            ->get();
        return view('registrations.index', compact('registrations'));
    }

    public function create(){
        $registration = new Registration();
        $guests = Guest::orderBy('name')->get();
        $events = $this->availableEvents();
        return view('registrations.create', compact('registration', 'guests', 'events'));
    }

    public function store(Request $request){
        $data = $this->validateData($request);

        DB::transaction(function () use ($data) {
            $this->checkBooking($data);
            Registration::create($data);
        });

        return redirect()->route('registrations.index')->with('message', 'Registration has been created successfully');
    }

    public function show(Registration $registration){
        $registration->load(['guest', 'event']);
        return view('registrations.show', compact('registration'));
    }

    public function edit(Registration $registration){
        $guests = Guest::orderBy('name')->get();
        $events = $this->availableEvents($registration);
        return view('registrations.edit', compact('registration', 'guests', 'events'));
    }

    public function update(Request $request, Registration $registration){
        $data = $this->validateData($request);

        DB::transaction(function () use ($data, $registration) {
            $this->checkBooking($data, $registration);
            $registration->update($data);
        });

        return redirect()->route('registrations.index')->with('message', 'Registration has been updated successfully');
    }

    public function destroy(Registration $registration){
        $registration->delete();
        return redirect()->route('registrations.index')->with('message', 'Registration has been deleted successfully');
    }

    private function validateData(Request $request): array{
        return $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'event_id' => 'required|exists:events,id',
            'reserved_spots' => 'required|integer|min:1',
            'status' => 'required|in:confirmed,cancelled',
        ]);
    }

    private function checkBooking(array $data, ?Registration $current = null): void{
        // A cancelled booking takes no spots
        if ($data['status'] === 'cancelled') {
            return;
        }

        // Lock this event's row until the transaction ends
        $event = Event::lockForUpdate()->findOrFail($data['event_id']);

        if (! in_array($event->status, ['planned', 'postponed'])) {
            throw ValidationException::withMessages(['event_id' => 'This event is not open for registration.']);
        }

        $duplicate = $event->registrations()
            ->where('guest_id', $data['guest_id'])
            ->where('status', 'confirmed')
            ->when($current, fn ($query) => $query->whereKeyNot($current->id))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages(['guest_id' => 'This guest is already registered for this event.']);
        }

        $available = $event->remainingCapacity();

        // When editing, don't count this booking's own spots against it
        if ($current && $current->status === 'confirmed' && $current->event_id == $event->id) {
            $available += $current->reserved_spots;
        }

        if ($data['reserved_spots'] > $available) {
            throw ValidationException::withMessages(['reserved_spots' => "Only {$available} spots are left."]);
        }
    }

    private function availableEvents(?Registration $current = null){
        return Event::withSum(['registrations as booked_spots' => fn ($query) => $query->where('status', 'confirmed')], 'reserved_spots')
        ->whereIn('status', ['planned', 'postponed'])
        ->orderBy('date')
        ->get()
        ->filter(fn ($event) => $event->capacity > $event->booked_spots || $event->id == $current?->event_id);
    }
}