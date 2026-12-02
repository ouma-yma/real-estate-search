@extends('layouts.admin')

@section('title', 'Réservations')

@section('content')
    <div class="admin-topbar">
        <h1>Réservations & demandes ({{ $messages->total() }})</h1>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="d-flex gap-2 mb-3 flex-wrap">
        <a href="{{ route('admin.reservations.index') }}"
            class="btn btn-sm {{ !request('filter') ? 'btn-admin-primary' : 'btn-outline-secondary' }}">
            Toutes
        </a>
        <a href="{{ route('admin.reservations.index', ['filter' => 'unread']) }}"
            class="btn btn-sm {{ request('filter') === 'unread' ? 'btn-admin-primary' : 'btn-outline-secondary' }}">
            Non lues
            @if ($unreadCount > 0)
                <span class="badge" style="background:#d6a04a;color:#1a1a1a;">{{ $unreadCount }}</span>
            @endif
        </a>
        <a href="{{ route('admin.reservations.index', ['filter' => 'visits']) }}"
            class="btn btn-sm {{ request('filter') === 'visits' ? 'btn-admin-primary' : 'btn-outline-secondary' }}">
            Demandes de visite
        </a>
    </div>

    <div class="admin-table">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:32px"></th>
                    <th>Nom</th>
                    <th>Contact</th>
                    <th>Sujet</th>
                    <th>Bien</th>
                    <th>Reçu</th>
                    <th style="width:120px"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                    <tr style="{{ !$msg->is_read ? 'background:#fffef7;' : '' }}">
                        <td>
                            @if (!$msg->is_read)
                                <span
                                    style="display:inline-block;width:8px;height:8px;background:#d6a04a;border-radius:50%;"></span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $msg->name }}</strong>
                            @if (!$msg->is_read)
                                <span class="pill pill-ok" style="font-size:.65rem;margin-left:.35rem;">Nouveau</span>
                            @endif
                        </td>
                        <td>
                            {{ $msg->phone }}
                            @if ($msg->email)
                                <br><small class="text-muted">{{ $msg->email }}</small>
                            @endif
                        </td>
                        <td><span class="pill pill-info" style="font-size:.7rem;">{{ $msg->topic_label }}</span></td>
                        <td><small class="text-muted">{{ $msg->listing_slug ?: '—' }}</small></td>
                        <td><small class="text-muted">{{ $msg->created_at->format('d/m/Y H:i') }}</small></td>
                        <td class="text-end">
                            <a href="{{ route('admin.reservations.show', $message ?? $msg) }}"
                                class="btn btn-sm btn-outline-secondary">Ouvrir</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Aucune réservation.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $messages->links('vendor.pagination.clean') }}</div>
@endsection
