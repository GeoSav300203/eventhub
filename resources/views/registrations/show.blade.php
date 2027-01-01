@extends('layouts.main')

@section('content')
<main class="py-5">
  <div class="container">
    <div class="row justify-content-md-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header card-title">
            <strong>Registration Details</strong>
          </div>           
          <div class="card-body">
            <div class="row">
              <div class="col-md-12">
                <div class="form-group row">
                  <label for="guest_id" class="col-md-3 col-form-label">Guest Name</label>
                  <div class="col-md-9">
                    <p class="form-control-plaintext text-muted">{{ $registration->guest->name }}</p>
                  </div>
                </div>

                <div class="form-group row">
                  <label for="event_id" class="col-md-3 col-form-label">Event</label>
                  <div class="col-md-9">
                    <p class="form-control-plaintext text-muted">{{ $registration->event->title }}</p>
                  </div>
                </div>

                <div class="form-group row">
                  <label for="spots_reserved" class="col-md-3 col-form-label">Spots Reserved</label>
                  <div class="col-md-9">
                    <p class="form-control-plaintext text-muted">{{ $registration->reserved_spots }}</p>
                  </div>
                </div>

                <div class="form-group row">
                  <label for="status" class="col-md-3 col-form-label">Status</label>
                  <div class="col-md-9">
                    <p class="form-control-plaintext text-muted">{{ $registration->status }}</p>
                  </div>
                </div>

                <hr>
                <div class="form-group row mb-0">
                  <div class="col-md-9 offset-md-3">
                      <a href="{{ route('registrations.edit', $registration) }}" class="btn btn-info">Edit</a>
                      <a href="{{ route('registrations.destroy', $registration) }}" class="btn-delete btn btn-outline-danger">Delete</a>
                      <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary">Back</a>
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