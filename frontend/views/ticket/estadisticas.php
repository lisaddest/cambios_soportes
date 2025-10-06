<div class="container-fluid py-4">
 <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>
                Filtros
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Departamento</label>
                    <select name="departamento" class="form-select" onchange="this.form.submit()">
                        <option value="todos" <?= $filters['departamento'] === 'todos' ? 'selected' : ''; ?>>Todos los departamentos</option>
                        <option value="sistemas" <?= $filters['departamento'] === 'sistemas' ? 'selected' : ''; ?>>Sistemas</option>
                        <option value="mantenimiento" <?= $filters['departamento'] === 'mantenimiento' ? 'selected' : ''; ?>>Mantenimiento</option>
                        <option value="pcm" <?= $filters['departamento'] === 'pcm' ? 'selected' : ''; ?>>PCM</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select" onchange="this.form.submit()">
                        <option value="todos" <?= $filters['estado'] === 'todos' ? 'selected' : ''; ?>>Todos los estados</option>
                        <option value="pendiente" <?= $filters['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendientes</option>
                        <option value="atendido" <?= $filters['estado'] === 'atendido' ? 'selected' : ''; ?>>Atendidos</option>
                        <option value="cancelado" <?= $filters['estado'] === 'cancelado' ? 'selected' : ''; ?>>Cancelados</option>
                        <option value="sin_evaluar" <?= $filters['estado'] === 'sin_evaluar' ? 'selected' : ''; ?>>Sin evaluar</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha desde</label>
                    <input type="date" name="fecha_desde" class="form-control" value="<?= $filters['fecha_desde']; ?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha hasta</label>
                    <input type="date" name="fecha_hasta" class="form-control" value="<?= $filters['fecha_hasta']; ?>" onchange="this.form.submit()">
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-chart-line me-2"></i>
                Tickets por Semana
            </h5>
        </div>
        <div class="card-body">
            <canvas id="weeklyChart" height="100"></canvas>
        </div>
    </div>

    <div class="mb-4">
        <h5 class="mb-3">
            <i class="fas fa-chart-bar me-2"></i>
            Estadísticas Generales
        </h5>
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card stat-card" onclick="location.href='/admin/solicitudes'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-primary me-3">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Total de Tickets</h6>
                            <h3 class="mb-0"><?= $stats['total']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card" onclick="location.href='/admin/solicitudes?estado=pendiente'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-warning me-3">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Pendientes</h6>
                            <h3 class="mb-0"><?= $stats['pendiente']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card" onclick="location.href='/admin/solicitudes?estado=atendido'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-success me-3">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Atendidos</h6>
                            <h3 class="mb-0"><?= $stats['atendido']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card" onclick="location.href='/admin/solicitudes?estado=sin_evaluar'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-secondary me-3">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Sin Evaluar</h6>
                            <h3 class="mb-0"><?= $stats['sin_evaluar']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($filters['departamento'] === 'todos'): ?>
        <div class="mb-4">
            <h5 class="mb-3">
                <i class="fas fa-users me-2"></i>
                Por Departamento
            </h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card stat-card" onclick="location.href='/admin/solicitudes?departamento=sistemas'">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-primary me-3">
                                <i class="fas fa-desktop"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-0">Sistemas</h6>
                                <h3 class="mb-0"><?= $stats['sistemas']; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card stat-card" onclick="location.href='/admin/solicitudes?departamento=mantenimiento'">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-success me-3">
                                <i class="fas fa-wrench"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-0">Mantenimiento</h6>
                                <h3 class="mb-0"><?= $stats['mantenimiento']; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card stat-card" onclick="location.href='/admin/solicitudes?departamento=pcm'">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-info me-3">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-0">PCM</h6>
                                <h3 class="mb-0"><?= $stats['pcm']; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="mb-4">
            <h5 class="mb-3">
                <i class="fas fa-users me-2"></i>
                Departamento Seleccionado
            </h5>
            <div class="row">
                <div class="col-md-4">
                    <?php 
                        $deptInfo = $departamentos[$filters['departamento']];
                        $deptStat = $stats[$filters['departamento']];
                    ?>
                    <div class="card stat-card" onclick="location.href='/admin/solicitudes?departamento=<?= $filters['departamento']; ?>'">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-<?= $deptInfo['color']; ?> me-3">
                                <i class="<?= $deptInfo['icon']; ?>"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-0"><?= $deptInfo['name']; ?></h6>
                                <h3 class="mb-0"><?= $deptStat; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-chart-line me-2"></i>
                Tickets Recientes
            </h5>
            <small class="text-muted">Últimos tickets registrados en el sistema</small>
        </div>
        <div class="card-body">
            <?php if (empty($recentTickets)): ?>
                <p class="text-muted text-center py-4">No hay tickets para mostrar con los filtros aplicados</p>
            <?php else: ?>
                <div class="space-y-3">
                    <?php 
                        $estadoColors = [
                            'pendiente' => 'warning',
                            'atendido' => 'success',
                            'cancelado' => 'danger',
                            'sin_evaluar' => 'secondary'
                        ];
                        
                        $prioridadColors = [
                            'baja' => 'info',
                            'media' => 'warning',
                            'alta' => 'danger',
                            'urgente' => 'dark'
                        ];
                        
                        foreach ($recentTickets as $ticket): 
                            $dept = $departamentos[$ticket['departamento']];
                    ?>
                    <div class="recent-ticket mb-3" onclick="location.href='/admin/tickets/<?= $ticket['id']; ?>'" style="cursor: pointer;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-<?= $dept['color']; ?> me-3" style="width: 40px; height: 40px; font-size: 1rem;">
                                    <i class="<?= $dept['icon']; ?>"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1"><?= htmlspecialchars($ticket['asunto']); ?></h6>
                                    <small class="text-muted">
                                        <?= htmlspecialchars($ticket['nombre']); ?> - 
                                        <?= htmlspecialchars($ticket['comandancia']); ?>
                                    </small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-<?= $prioridadColors[strtolower($ticket['prioridad'])]; ?>">
                                    <?= ucfirst($ticket['prioridad']); ?>
                                </span>
                                <span class="badge bg-<?= $estadoColors[$ticket['estado']]; ?>">
                                    <?= str_replace('_', ' ', ucfirst($ticket['estado'])); ?>
                                </span>
                                <small class="text-muted">
                                    <?= date('d/m/Y', strtotime($ticket['created_at'])); ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('weeklyChart').getContext('2d');
const weeklyChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($weeklyData['labels']); ?>,
        datasets: [{
            label: 'Tickets por Semana',
            data: <?= json_encode($weeklyData['data']); ?>,
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Progreso de Tickets Semanales'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>
