<form action="{{ route('registrations.index') }}" method="GET" class="form-inline justify-content-end mb-3">
    <input type="text" name="event" value="{{ request('event') }}" placeholder="Event title" class="form-control mr-2">
    <input type="text" name="guest" value="{{ request('guest') }}" placeholder="Guest name" class="form-control mr-2">
    <button type="submit" class="btn btn-primary mr-2">Search</button>
    <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary">Clear</a>
</form>