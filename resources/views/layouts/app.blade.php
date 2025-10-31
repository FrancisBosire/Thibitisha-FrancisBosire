<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') - Thibitisha</title>

  <!-- MDB Material Design Bootstrap CSS -->
  <link
    href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.0/mdb.min.css"
    rel="stylesheet"
  />

  <style>
    /* Active and hover navbar link styles */
    .navbar .nav-link {
      color: #0a4275;
      font-weight: 500;
      transition: color 0.3s ease, transform 0.2s ease;
    }

    .navbar .nav-link:hover {
      color: #0d6efd;
      transform: scale(1.05);
    }

    .navbar .nav-link.active {
      color: #0d6efd;
      font-weight: 600;
      text-decoration: underline;
    }

    footer {
      background: #f8f9fa;
      color: #6c757d;
      font-size: 0.9rem;
    }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
      <img src="{{ asset('images/logo.png') }}" alt="Logo" width="40" height="40" class="me-2">
      <strong>Thibitisha</strong>
    </a>

    <!-- Navbar toggler -->
    <button
      class="navbar-toggler"
      type="button"
      data-mdb-toggle="collapse"
      data-mdb-target="#navbarNav"
      aria-controls="navbarNav"
      aria-expanded="false"
      aria-label="Toggle navigation"
    >
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar links -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
        </li>
        <li class="nav-item">
          <a href="{{ url('/about') }}" class="nav-link {{ request()->is('about') ? 'active' : '' }}">About</a>
        </li>
        <li class="nav-item">
          <a href="{{ url('/verify') }}" class="nav-link {{ request()->is('verify') ? 'active' : '' }}">Verify</a>
        </li>
        <li class="nav-item">
          <a href="{{ url('/mkubwa') }}" class="nav-link {{ request()->is('mkubwa') ? 'active' : '' }}">Admin Panel</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<main class="flex-grow-1 py-4">
  <div class="container">
    @yield('content')
  </div>
</main>

<footer class="text-center py-3 mt-auto shadow-sm">
  <small>© {{ date('Y') }} Thibitisha. All rights reserved.</small>
</footer>

<!-- MDB JavaScript -->
<script
  type="text/javascript"
  src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.0/mdb.min.js"
></script>
</body>
</html>
