<!DOCTYPE html>
<html>
<head>
    <title>Editar Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card col-md-6 mx-auto shadow">
            <div class="card-header bg-warning">
                <strong>Editar Ticket #{{ $ticket['id'] }}</strong>
            </div>
            <div class="card-body">
                <form action="{{ route('ticket.update', $ticket['id']) }}" method="POST">
                    @csrf
                    @method('PUT') 

                    <div class="mb-3">
                        <label>Título</label>
                        <input type="text" name="title" class="form-control" value="{{ $ticket['title'] }}" required>
                    </div>

                    <div class="row">


                    <div class="col-md-6 mb-3">
                        <label>Estatus</label>
                        <select name="status" class="form-select">
                            <option value="pendiente" {{ ($ticket['status'] ?? '') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="proceso" {{ ($ticket['status'] ?? '') == 'proceso' ? 'selected' : '' }}>En Proceso</option>
                            <option value="terminado" {{ ($ticket['status'] ?? '') == 'terminado' ? 'selected' : '' }}>Terminado</option>
                        </select>
                    </div>
    

                    <div class="mb-3">
                        <label>Prioridad</label>
                        <select name="priority" class="form-select">
                            <option value="Baja" {{ $ticket['priority'] == 'Baja' ? 'selected' : '' }}>Baja</option>
                            <option value="Media" {{ $ticket['priority'] == 'Media' ? 'selected' : '' }}>Media</option>
                            <option value="Alta" {{ $ticket['priority'] == 'Alta' ? 'selected' : '' }}>Alta</option>
                        </select>
                    </div>
                </div>

                    <div class="mb-3">
                        <label>Descripción</label>
                        <textarea name="description" class="form-control" rows="4" required>{{ $ticket['description'] }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Ticket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>