<?php
/**
 * Vista: Listado de Ofertas Laborales
 * Muestra todas las ofertas de trabajo disponibles
 */
?>

<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Bolsa de Trabajo</h1>
            <p class="text-muted mb-0">Ofertas laborales disponibles para egresados</p>
        </div>
        <a href="<?= base_url('ofertas/crear') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nueva Oferta
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" placeholder="Buscar por título o empresa..." value="<?= esc($_GET['search'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="modalidad">
                        <option value="">Todas las modalidades</option>
                        <option value="Presencial">Presencial</option>
                        <option value="Remoto">Remoto</option>
                        <option value="Híbrido">Híbrido</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="estado">
                        <option value="">Todos los estados</option>
                        <option value="Activa">Activas</option>
                        <option value="Cerrada">Cerradas</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Ofertas -->
    <div class="card">
        <div class="card-body">
            <?php if (empty($ofertas)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-briefcase fa-4x text-muted mb-3"></i>
                    <p class="text-muted">No hay ofertas laborales registradas</p>
                    <a href="<?= base_url('ofertas/crear') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Crear primera oferta
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Título del Puesto</th>
                                <th>Empresa</th>
                                <th>Ubicación</th>
                                <th>Modalidad</th>
                                <th>Salario</th>
                                <th>Publicado</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ofertas as $oferta): ?>
                                <tr>
                                    <td>
                                        <strong><?= esc($oferta['titulo']) ?></strong>
                                        <?php if ($oferta['destacada']): ?>
                                            <span class="badge bg-warning text-dark ms-2">
                                                <i class="fas fa-star"></i> Destacada
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div>
                                            <?= esc($oferta['empresa_nombre']) ?>
                                            <?php if (!empty($oferta['empresa_ruc'])): ?>
                                                <small class="text-muted d-block">RUC: <?= esc($oferta['empresa_ruc']) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td><?= esc($oferta['ubicacion']) ?></td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= esc($oferta['modalidad']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($oferta['salario_min'] && $oferta['salario_max']): ?>
                                            S/ <?= number_format($oferta['salario_min'], 0) ?> - <?= number_format($oferta['salario_max'], 0) ?>
                                        <?php elseif ($oferta['salario_min']): ?>
                                            Desde S/ <?= number_format($oferta['salario_min'], 0) ?>
                                        <?php else: ?>
                                            <span class="text-muted">No especificado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= date('d/m/Y', strtotime($oferta['fecha_publicacion'])) ?>
                                    </td>
                                    <td>
                                        <?php if ($oferta['estado'] == 'Activa'): ?>
                                            <span class="badge bg-success">Activa</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Cerrada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?= base_url('ofertas/ver/' . $oferta['id']) ?>" 
                                               class="btn btn-sm btn-info" 
                                               title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('ofertas/editar/' . $oferta['id']) ?>" 
                                               class="btn btn-sm btn-warning" 
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger" 
                                                    onclick="confirmarEliminar(<?= $oferta['id'] ?>)"
                                                    title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <?php if (isset($pager)): ?>
                    <div class="d-flex justify-content-center mt-4">
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function confirmarEliminar(id) {
    if (confirm('¿Está seguro de eliminar esta oferta laboral?')) {
        window.location.href = '<?= base_url('ofertas/eliminar/') ?>' + id;
    }
}
</script>
