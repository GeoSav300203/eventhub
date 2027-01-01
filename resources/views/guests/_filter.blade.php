<form action="{{ route('guests.index') }}" method="GET" class="form-inline justify-content-end mb-3">
    <input type="text" name="name" value="{{ request('name') }}" placeholder="Guest name" class="form-control mr-2">
    <button type="submit" class="btn btn-primary mr-2">Search</button>
    <a href="{{ route('guests.index') }}" class="btn btn-outline-secondary">Clear</a>
</form>