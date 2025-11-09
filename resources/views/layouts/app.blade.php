<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'ClientHQ Dashboard')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
</head>
<body>
  <div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
      <h4>ClientHQ</h4>
      <ul class="nav flex-column mt-4">
        <li class="nav-item"><a href="/dashboard" class="nav-link text-white">🏠 Dashboard</a></li>
        <li class="nav-item"><a href="/clients" class="nav-link text-white">👥 Clients</a></li>
        <li class="nav-item"><a href="/services" class="nav-link text-white">🧩 Services</a></li>
        <li class="nav-item"><a href="/reminders" class="nav-link text-white">⏰ Reminders</a></li>
      </ul>
    </div>

    <!-- Main Content -->
    <div class="p-4 flex-grow-1">
      <nav class="navbar navbar-light bg-light mb-3">
        <span>Welcome, {{ Auth::user()->name }}</span>
        <a href="/logout" class="btn btn-outline-danger btn-sm">Logout</a>
      </nav>

      @yield('content')
    </div>
  </div>
</body>
</html>
