<!DOCTYPE html>
<html lang="fr">
  
<head>
  <link rel="stylesheet" href="{{ asset('css/safebackup.css') }}">
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') - SafeBackup</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="{{ asset('css/safebackup.css') }}" rel="stylesheet"></head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark d-md-none"><div class="container-fluid">
  <span class="navbar-brand">SafeBackup</span>
  <button class="navbar-toggler" data-bs-toggle="offcanvas" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
</div></nav>
<div class="d-md-flex">
  <div class="offcanvas-md offcanvas-start text-bg-dark flex-shrink-0" id="menu" style="width:240px">
    <div class="offcanvas-body d-flex flex-column p-3 min-vh-100">
      <h4 class="mb-4">SafeBackup</h4>
      <ul class="nav nav-pills flex-column gap-1">
          @foreach(['dashboard' => 'Dashboard', 'equipments.index' => 'Équipements', 'backups.index' => 'Sauvegardes', 'schedules.index' => 'Planifications', 'history.index' => 'Historique', 'notifications.index' => 'Notifications', 'users.index' => 'Utilisateurs'] as $route => $label)
          @continue($route === 'users.index' && ! auth()->user()->isAdmin())
          <li><a href="{{ route($route) }}" class="nav-link text-white {{ request()->routeIs(explode('.', $route)[0].'*') ? 'active' : '' }}">{{ $label }}</a></li>
        @endforeach
      </ul>
      <form method="POST" action="{{ route('logout') }}" class="mt-auto">
        @csrf
        <p class="small mb-2">{{ auth()->user()->name }}</p>
        <button class="btn btn-outline-light btn-sm">Se déconnecter</button>
      </form>
    </div>
  </div>
  <main class="flex-grow-1 p-4">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @yield('content')
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
