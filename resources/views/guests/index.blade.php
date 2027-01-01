@extends('layouts.main')

@section('title', 'All Guests')

@section('content')
<main class="py-5">
  <div class="container">
    <div class="card">
      <div class="card-header card-title">
        <div class="d-flex align-items-center">
          <h2 class="mb-0">All Guests</h2>
          <div class="ml-auto">
            <a href="{{ route('guests.create') }}" class="btn btn-success"><i class="fa fa-plus-circle"></i> Add New</a>
          </div>
        </div>
      </div>
      <div class="card-body">
        @include('guests._filter')
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Name</th>
              <th scope="col">Email</th>
              <th scope="col">Phone</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
            <tbody>
                @foreach ($guests as $guest)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $guest->name }}</td>
                        <td>{{ $guest->email }}</td>
                        <td>{{ $guest->phone }}</td>
                        <td width="150">
                            <a href="{{ route('guests.show', $guest) }}" class="btn btn-sm btn-circle btn-outline-info" title="Show"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('guests.edit', $guest) }}" class="btn btn-sm btn-circle btn-outline-secondary" title="Edit"><i class="fa fa-edit"></i></a>
                            <a href="{{ route('guests.destroy', $guest) }}" class="btn-delete btn-sm btn-circle btn-outline-danger" title="Delete"><i class="fa fa-times"></i></a>
                        </td>
                    </tr>
                @endforeach

                @if ($guests->isEmpty())
                    <tr>
                        <td colspan="7" class="text-center">No Guests found.</td>
                    </tr>
                @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
@endsection