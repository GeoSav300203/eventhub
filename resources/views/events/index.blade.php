@extends('layouts.main')

@section('title', 'All Events')

@section('content')
<main class="py-5">
  <div class="container">
    <div class="card">
      <div class="card-header card-title">
        <div class="d-flex align-items-center">
          <h2 class="mb-0">All Events</h2>
          <div class="ml-auto">
            <a href="{{ route('events.create') }}" class="btn btn-success"><i class="fa fa-plus-circle"></i> Add New</a>
          </div>
        </div>
      </div>
      <div class="card-body">
        @include('events._filter')
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Title</th>
              <th scope="col">Location</th>
              <th scope="col">Date</th>
              <th scope="col">Capacity</th>
              <th scope="col">Status</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
                @foreach ($events as $event)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $event->title }}</td>
                        <td>{{ $event->location }}</td>
                        <td>{{ $event->date->format('d/m/Y H:i') }}</td>
                        <td>{{ $event->capacity }}</td>
                        <td>{{ ucfirst($event->status) }}</td>
                        <td width="150">
                            <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-circle btn-outline-info" title="Show"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('events.edit', $event) }}" class="btn btn-sm btn-circle btn-outline-secondary" title="Edit"><i class="fa fa-edit"></i></a>
                            <a href="{{ route('events.destroy', $event) }}" class="btn-delete btn btn-sm btn-circle btn-outline-danger" title="Delete"><i class="fa fa-times"></i></a>
                        </td>
                    </tr>
                @endforeach

                @if ($events->isEmpty())
                    <tr>
                        <td colspan="7" class="text-center">No events found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
@endsection