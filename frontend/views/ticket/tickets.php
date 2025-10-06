<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <a href="/admin" class="btn btn-outline-light btn-sm me-3">
                <i class="fas fa-chart-bar me-1"></i> Dashboard
            </a>
            <h4 class="navbar-brand mb-0">Gestión de Tickets</h4>
        </div>
        <div class="text-light">
            <?= count($tickets); ?> de <?= $totalTickets; ?> tickets
        </div>
    </div>
</nav>

<div class="container-fluid py-4">
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i> Filtros y Búsqueda
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Buscar tickets..."
                               value="<?= htmlspecialchars($filters['search']); ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="area" class="form-select">
                        <option value="todos" <?= $filters['area'] === 'todos' ? 'selected' : ''; ?>>Todas las áreas</option>
                        <?php foreach ($comandancias as $idCom => $nombreCom): ?>
                            <option value="<?= htmlspecialchars($idCom); ?>" <?= $filters['area'] == $idCom ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($nombreCom); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="estatus" class="form-select">
                        <option value="todos" <?= $filters['estatus'] === 'todos' ? 'selected' : ''; ?>>Todos los estatus</option>
                        <?php foreach ($estatusList as $idEst => $nombreEst): ?>
                            <option value="<?= $idEst; ?>" <?= $filters['estatus'] == $idEst ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($nombreEst); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="comandancia" class="form-select">
                        <option value="todos" <?= $filters['comandancia'] === 'todos' ? 'selected' : ''; ?>>Todas las comandancias</option>
                        <?php foreach ($comandancias as $idCom => $nombreCom): ?>
                            <option value="<?= $idCom; ?>" <?= $filters['comandancia'] == $idCom ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($nombreCom); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="fecha" <?= $filters['sort'] === 'fecha' ? 'selected' : ''; ?>>Fecha</option>
                        <option value="estatus" <?= $filters['sort'] === 'estatus' ? 'selected' : ''; ?>>Estatus</option>
                        <option value="area" <?= $filters['sort'] === 'area' ? 'selected' : ''; ?>>Área</option>
                        <option value="asunto" <?= $filters['sort'] === 'asunto' ? 'selected' : ''; ?>>Asunto</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($tickets)): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3 fs-5">No se encontraron tickets con los filtros aplicados</p>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($tickets as $ticket): ?>
                <div class="col-12 mb-4">
                    <div class="card ticket-card">
                        <div class="card-body">
                            <div class="row align-items-start">
                                <div class="col-md-9">
                                    <div class="d-flex align-items-center mb-2">
                                        <h5 class="mb-0 me-2"><?= htmlspecialchars($ticket->asunto); ?></h5>
                                        <span class="badge bg-light text-dark">#<?= $ticket->id; ?></span>
                                    </div>
                                    <p class="text-muted mb-3">
                                        <?= htmlspecialchars(mb_substr($ticket->descripcion, 0, 150)) . (mb_strlen($ticket->descripcion) > 150 ? '…' : ''); ?>
                                    </p>
                                    <div class="row text-sm">
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Solicitante:</strong> <?= htmlspecialchars($ticket->contacto_nombre); ?></p>
                                            <?php if ($ticket->contacto_telefono): ?>
                                                <p class="mb-1"><strong>Teléfono:</strong> <?= htmlspecialchars($ticket->contacto_telefono); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Comandancia:</strong> <?= htmlspecialchars($comandancias[$ticket->ubicacion_comandancia] ?? ''); ?></p>
                                            <p class="mb-1"><strong>Creado:</strong> <?= date('d/m/Y H:i', strtotime($ticket->created_at)); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 text-end">
                                    <div class="mb-3">
                                        <form method="POST" action="/ticket/update-status" class="d-inline">
                                            <input type="hidden" name="ticket_id" value="<?= $ticket->id; ?>">
                                            <select name="nuevo_estado" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <?php foreach ($estatusList as $idEst => $nombreEst): ?>
                                                    <option value="<?= $idEst; ?>" <?= $ticket->estatus == $idEst ? 'selected' : ''; ?>>
                                                        <?= htmlspecialchars($nombreEst); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </form>
                                    </div>

                                    <div class="btn-group-vertical" role="group">
                                        <a href="/ticket/view?id=<?= $ticket->id; ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="/ticket/edit?id=<?= $ticket->id; ?>" class="btn btn-outline-secondary btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="/ticket/delete?id=<?= $ticket->id; ?>" class="btn btn-outline-danger btn-sm"
                                           onclick="return confirm('¿Seguro que quieres eliminar este ticket?');">
                                            <i class="fas fa-trash"></i>
                                        </a>

                                        <?php $cerradoId = 4; ?>
                                        <?php if ($ticket->estatus == $cerradoId): ?>
                                            <a href="/ticket/evaluar?id=<?= $ticket->id; ?>" class="btn btn-outline-warning btn-sm">
                                                <i class="fas fa-star"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
