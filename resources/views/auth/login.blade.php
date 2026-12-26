<!DOCTYPE html>
<html lang="fr">
  
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Connexion - SafeBackup</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="{{ asset('css/safebackup.css') }}" rel="stylesheet"></head>
<body class="bg-dark d-flex align-items-center min-vh-100">
<div class="container" style="max-width:420px">
  <div class="card p-4">
    <h1 class="h3 mb-4">SafeBackup</h1>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('login') }}">
      @csrf
      <label class="form-label">Email</label>
      <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-3" required autofocus>
      <label class="form-label">Mot de passe</label>
      <input type="password" name="password" class="form-control mb-3" required>
      <button class="btn btn-primary w-100">Se connecter</button>
    </form>
  </div>
</div>
</body>
</html>
