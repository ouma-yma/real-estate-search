@extends('layouts.admin')
@section('title', 'Estimations')

@section('content')
  <div class="admin-topbar">
    <h1>Demandes d'estimation ({{ $estimations->total() }})</h1>
  </div>

  @if(session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif

  <div class="admin-table">
    <table class="table">
      <thead>
        <tr>
          <th>Date</th><th>Client</th><th>Contact</th><th>Bien</th><th>Délai</th><th>Statut</th><th></th>
        </tr>
      </thead>
      <tbody>
        @forelse($estimations as $e)
          <tr>
            <td><small>{{ $e->created_at->format('d/m/Y') }}</small></td>
            <td><strong>{{ $e->name }}</strong><br><small>{{ $e->email ?? 'Pas d\'email' }}</small></td>
            <td><a href="tel:{{ $e->phone }}" class="text-decoration-none">{{ $e->phone }}</a></td>
            <td>{{ $e->type_label }} · {{ $e->area_m2 }} m²<br><small class="text-muted">{{ $e->address }}</small></td>
            <td><span class="pill {{ $e->timeline === 'urgent' ? 'pill-warn' : 'pill-info' }}" style="font-size:.7rem;">{{ $e->timeline_label }}</span></td>
            <td>
              <form action="{{ route('admin.estimations.updateStatus', $e) }}" method="POST">
                @csrf @method('PATCH')
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width:130px;">
                  <option value="new" {{ $e->status === 'new' ? 'selected' : '' }}>🟡 Nouveau</option>
                  <option value="contacted" {{ $e->status === 'contacted' ? 'selected' : '' }}>🔵 Contacté</option>
                  <option value="visited" {{ $e->status === 'visited' ? 'selected' : '' }}>🟢 Visité</option>
                  <option value="mandate_signed" {{ $e->status === 'mandate_signed' ? 'selected' : '' }}>✅ Mandat signé</option>
                  <option value="lost" {{ $e->status === 'lost' ? 'selected' : '' }}>⚪ Perdu</option>
                </select>
              </form>
            </td>
            <td class="text-end">
              <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $e->phone) }}?text={{ urlencode('Bonjour ' . $e->name . ', je vous contacte concernant votre demande d\'estimation pour le bien situé à ' . $e->address) }}" target="_blank" class="btn btn-sm btn-success">WhatsApp</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center py-4 text-muted">Aucune demande pour le moment.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-3">{{ $estimations->links('vendor.pagination.clean') }}</div>
@endsection