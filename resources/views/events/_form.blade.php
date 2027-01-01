<div class="row">
  <div class="col-md-12">
    <div class="form-group row">
      <label for="title" class="col-md-3 col-form-label">Title</label>
      <div class="col-md-9">
        <input type="text" name="title" id="title" value="{{ old('title', $event->title) }}" class="form-control @error('title') is-invalid @enderror">
        @error('title')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form-group row">
      <label for="description" class="col-md-3 col-form-label">Description</label>
      <div class="col-md-9">
        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $event->description) }}</textarea>
        @error('description')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form-group row">
      <label for="location" class="col-md-3 col-form-label">Location</label>
      <div class="col-md-9">
        <input type="text" name="location" id="location" value="{{ old('location', $event->location) }}" class="form-control @error('location') is-invalid @enderror">
        @error('location')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="form-text">
          <a class="text-muted" href="https://www.openstreetmap.org/copyright">Location Data © OpenStreetMap contributors (ODbL)</a>
        </small>
      </div>
    </div>

    <div class="form-group row">
      <label for="date" class="col-md-3 col-form-label">Date</label>
      <div class="col-md-9">
        <input type="datetime-local" name="date" id="date" value="{{ old('date', $event->date?->format('Y-m-d\TH:i')) }}" class="form-control @error('date') is-invalid @enderror">
        @error('date')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form-group row">
      <label for="capacity" class="col-md-3 col-form-label">Capacity</label>
      <div class="col-md-9">
        <input type="number" min="1" step="1" name="capacity" id="capacity" value="{{ old('capacity', $event->capacity) }}" class="form-control @error('capacity') is-invalid @enderror">
        @error('capacity')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form-group row">
      <label for="status" class="col-md-3 col-form-label">Status</label>
      <div class="col-md-9">
        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
          @foreach (['planned', 'postponed', 'cancelled', 'held'] as $status)
            <option value="{{ $status }}" {{ $status == old('status', $event->status) ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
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
        <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </div>
  </div>
</div>