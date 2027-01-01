<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Home') | EventHub</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Varela+Round">
    <!-- Bootstrap -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet">
  </head>
  <body>
    <!-- navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="container">
        <a class="navbar-brand text-uppercase" href="{{ route('events.index') }}">
            <strong>EventHub</strong> 
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-toggler" aria-controls="navbar-toggler" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- /.navbar-header -->
        <div class="collapse navbar-collapse" id="navbar-toggler">
          <ul class="navbar-nav">
            <li class="nav-item {{ request()->routeIs('events.*') ? 'active' : '' }}">
              <a href="{{ route('events.index') }}" class="nav-link">Events</a>
            </li>
            <li class="nav-item {{ request()->routeIs('guests.*') ? 'active' : '' }}">
              <a href="{{ route('guests.index') }}" class="nav-link">Guests</a>
            </li>
            <li class="nav-item {{ request()->routeIs('registrations.*') ? 'active' : '' }}">
              <a href="{{ route('registrations.index') }}" class="nav-link">Registrations</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    @if (session('message'))
      <div class="container">
        <div class="alert alert-success">{{ session('message') }}</div>
      </div>
    @endif

    @yield('content')

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>

    <form id="form-delete" method="POST" style="display: none">
      @method('DELETE')
      @csrf
    </form>
    <script src="{{ asset('assets/js/app.js') }}"></script>
  </body>
</html>