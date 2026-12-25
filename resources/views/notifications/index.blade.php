@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<h2 class="mb-4">Notifications</h2>
@forelse($notifications as $n)
  <div class="card p-3 mb-2 {{ $n->is_read ? '' : 'border-primary' }}">
    <strong>{{ $n->title }}</strong>
    <p class="mb-2">{{ $n->message }} ({{ $n->created_at->format('d/m/Y H:i') }})</p>
    <div class="d-flex gap-2">
      @unless($n->is_read)
        <form method="POST" action="{{ route('notifications.update', $n) }}">@csrf @method('PUT')<button class="btn btn-primary btn-sm">Marquer comme lue</button></form>
      @endunless
      <form method="POST" action="{{ route('notifications.destroy', $n) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Supprimer</button></form>
    </div>
  </div>
@empty
  <p>Aucune notification.</p>
@endforelse
@endsection