<form action="{{ route('events.index') }}" method="GET" class="form-inline justify-content-end mb-3">
    <select name="bookability" class="form-control mr-2">
        <option value="">All Events</option>
        <option value="available" {{ request('bookability') == 'available' ? 'selected' : '' }}>Available</option>
        <option value="full" {{ request('bookability') == 'full' ? 'selected' : '' }}>Fully Booked</option>
    </select>
    <button type="submit" class="btn btn-primary mr-2">Filter</button>
    <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">Clear</a>
</form>