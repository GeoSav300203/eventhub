@extends('layouts.main')

@section('content')
<main class="py-5">
  <div class="container">
    <div class="row justify-content-md-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header card-title">
            <strong>Event Details</strong>
          </div>           
          <div class="card-body">
            <div class="row">
              <div class="col-md-12">
                <div class="form-group row">
                  <label for="title" class="col-md-3 col-form-label">Title</label>
                  <div class="col-md-9">
                    <p class="form-control-plaintext text-muted">{{ $event->title }}</p>
                  </div>
                </div>

                <div class="form-group row">
                  <label for="description" class="col-md-3 col-form-label">Description</label>
                  <div class="col-md-9">
                    <p class="form-control-plaintext text-muted">{{ $event->description }}</p>
                  </div>
                </div>

                <div class="form-group row">
                  <label for="location" class="col-md-3 col-form-label">Location</label>
                  <div class="col-md-9">
                    <p class="form-control-plaintext text-muted">{{ $event->location }}</p>
                  </div>
                </div>

                <div class="form-group row">
                  <label for="date" class="col-md-3 col-form-label">Date</label>
                  <div class="col-md-9">
                    <p class="form-control-plaintext text-muted">{{ $event->date->format('d/m/Y H:i') }}</p>
                  </div>
                </div>

                <div class="form-group row">
                  <label for="capacity" class="col-md-3 col-form-label">Capacity</label>
                  <div class="col-md-9">
                    <p class="form-control-plaintext text-muted">{{ $event->capacity }}</p>
                  </div>
                </div>

                <div class="form-group row">
                  <label for="status" class="col-md-3 col-form-label">Status</label>
                  <div class="col-md-9">
                    <p class="form-control-plaintext text-muted">{{ $event->status }}</p>
                  </div>
                </div>

                <hr>
                <div class="form-group row mb-0">
                  <div class="col-md-9 offset-md-3">
                      <a href="{{ route('events.edit', $event) }}" class="btn btn-info">Edit</a>
                      <a href="{{ route('events.destroy', $event) }}" class="btn-delete btn btn-outline-danger">Delete</a>
                      <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">Back</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection