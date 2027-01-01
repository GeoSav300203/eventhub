<div class="row">
  <div class="col-md-12">
    <div class="form-group row">
      <label for="guest_id" class="col-md-3 col-form-label">Guest</label>
      <div class="col-md-9">
        <select name="guest_id" id="guest_id" class="form-control @error('guest_id') is-invalid @enderror">
          <option value="">Select a guest</option>
          @foreach ($guests as $guest)
            <option value="{{ $guest->id }}" {{ $guest->id == old('guest_id', $registration->guest_id) ? 'selected' : '' }}>
              {{ $guest->name }} ({{ $guest->email }})
            </option>
          @endforeach
        </select>
        @error('guest_id')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form-group row">
      <label for="event_id" class="col-md-3 col-form-label">Event</label>
      <div class="col-md-9">
        <select name="event_id" id="event_id" class="form-control @error('event_id') is-invalid @enderror">
          <option value="">Select an event</option>
          @foreach ($events as $event)
            <option value="{{ $event->id }}" {{ $event->id == old('event_id', $registration->event_id) ? 'selected' : '' }}>
              {{ $event->title }} ({{ $event->capacity - $event->booked_spots }} spots left)
            </option>
          @endforeach
        </select>
        @error('event_id')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form-group row">
      <label for="reserved_spots" class="col-md-3 col-form-label">Spots</label>
      <div class="col-md-9">
        <input type="number" min="1" name="reserved_spots" id="reserved_spots" value="{{ old('reserved_spots', $registration->reserved_spots ?? 1) }}" class="form-control @error('reserved_spots') is-invalid @enderror">
        @error('reserved_spots')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form-group row">
      <label for="status" class="col-md-3 col-form-label">Status</label>
      <div class="col-md-9">
        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
          @foreach (['confirmed', 'cancelled'] as $status)
            <option value="{{ $status }}" {{ $status == old('status', $registration->status) ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
          @endforeach
        </select>
        @error('status')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <hr>
    <div class="form-group row mb-0">
      <div class="col-md-9 offset-md-3">
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </div>
  </div>
</div>