<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">Sistema de Tickets</span>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-outline-danger btn-sm">Salir</button>
    </form>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Nuevo Ticket</h5>
                <form action="{{ route('ticket.store') }}" method="POST">
                    @csrf
                    <input type="text" name="title" class="form-control mb-2" placeholder="Título" required>
                    <select name="priority" class="form-select mb-2">
                        <option value="Baja">Baja</option>
                        <option value="Media">Media</option>
                        <option value="Alta">Alta</option>
                    </select>
                    <textarea name="description" class="form-control mb-2" placeholder="Descripción" required></textarea>
                    <button class="btn btn-success w-100">Guardar</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-white shadow-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Prioridad</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $ticket)
                    <tr>
                        <td>{{ $ticket['id'] }}</td>
                        <td>{{ $ticket['title'] }}</td>
                        <td>{{ $ticket['priority'] ?? 'N/A' }}</td>
                        <td>
                            <div class="d-flex gap-2">
                            <a href="{{ route('ticket.edit', $ticket['id']) }}" class="btn btn-warning btn-sm">Editar</a>

                            <form action="{{ route('ticket.delete', $ticket['id']) }}" method="POST" onsubmit="return confirm('¿Seguro?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>