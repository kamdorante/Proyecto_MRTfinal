@extends('layouts.app') {{-- Asegúrate de usar tu layout principal --}}

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">{{ __('Mis Notificaciones') }}</div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        @forelse ($notifications as $notification)
                            <div class="card mb-3 {{ $notification->read_at ? 'bg-light' : 'bg-info bg-opacity-10' }}">
                                <div class="card-body">
                                    <p class="card-text">
                                        <strong>{{ $notification->data['message'] ?? 'Nueva notificación' }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            Hace {{ $notification->created_at->diffForHumans() }}
                                            @if (!$notification->read_at)
                                                <span class="badge bg-warning text-dark ms-2">Nueva</span>
                                            @endif
                                        </small>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            @if (isset($notification->data['product_id']))
                                                <a href="{{ route('notifications.show', $notification->id) }}" class="btn btn-sm btn-primary">
                                                    Ver Detalles del Producto
                                                </a>
                                            @endif
                                        </div>
                                        @if (!$notification->read_at)
                                            <a href="{{ route('notifications.show', $notification->id) }}" class="btn btn-sm btn-outline-secondary">
                                                Marcar como Leída
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p>No tienes notificaciones en este momento.</p>
                        @endforelse

                        <div class="d-flex justify-content-center">
                            {{ $notifications->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection