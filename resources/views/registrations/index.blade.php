@extends('layouts.main')

@section('title', 'All Registrations')

@section('content')
<main class="py-5">
  <div class="container">
    <div class="card">
      <div class="card-header card-title">
        <div class="d-flex align-items-center">
          <h2 class="mb-0">All Registrations</h2>
          <div class="ml-auto">
            <a href="{{ route('registrations.create') }}" class="btn btn-success"><i class="fa fa-plus-circle"></i> Add New</a>
          </div>
        </div>
      </div>
      <div class="card-body">
        @include('registrations._filter')
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Guest</th>
              <th scope="col">Event</th>
              <th scope="col">Reserved Spots</th>
              <th scope="col">Status</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($registrations as $registration)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $registration->guest->name }}</td>
                        <td>{{ $registration->event->title }}</td>
                        <td>{{ $registration->reserved_spots }}</td>
                        <td>{{ ucfirst($registration->status) }}</td>
                        <td width="150">
                            <a href="{{ route('registrations.show', $registration) }}" class="btn btn-sm btn-circle btn-outline-info" title="Show"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('registrations.edit', $registration) }}" class="btn btn-sm btn-circle btn-outline-secondary" title="Edit"><i class="fa fa-edit"></i></a>
                            <a href="{{ route('registrations.destroy', $registration) }}" class="btn-delete btn-sm btn-circle btn-outline-danger" title="Delete"><i class="fa fa-times"></i></a>
                        </td>
                    </tr>
                @endforeach

                @if ($registrations->isEmpty())
                    <tr>
                        <td colspan="7" class="text-center">No Registrations found.</td>
                    </tr>
                @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
@endsection