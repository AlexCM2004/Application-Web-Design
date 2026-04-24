@extends('layouts.tickets')
@section('title', 'Todos los Tickets')
@section('content')
<div class="container py-4">
    <h2 class="mb-4">Todos los Tickets</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th><th>Cliente</th><th>Descripción</th>
                <th>Estado</th><th>Urgencia</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
            <tr>
                <td><code>{{ $ticket->numero_reporte }}</code></td>
                <td>{{ $ticket->cliente_nombre }}</td>
                <td>{{ $ticket->descripcion_corta }}</td>
                <td>
                    <span class="badge bg-secondary">
                        {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                    </span>
                </td>
                <td><span class="badge bg-warning">{{ ucfirst($ticket->nivel_urgencia) }}</span></td>
                <td>
                    @if($ticket->status !== 'finalizada')
                        <form action="{{ route('tickets.close', $ticket) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('¿Cerrar este ticket?')">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-danger">Cerrar</button>
                        </form>
                    @else
                        <span class="text-muted">Cerrado</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection