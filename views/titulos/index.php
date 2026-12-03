<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db          = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$titulos     = $tituloModel->getAll();

$pageTitle = 'Títulos';
$active    = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        Listado de títulos (<?= count($titulos) ?>)
        <a class="btn btn-sm btn-bm" href="crear.php"><i class="bi bi-plus-circle"></i> Nuevo título</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr><th>ID</th><th>Título</th><th>Tipo</th><th>Editorial</th><th class="text-end">Precio</th><th class="text-end">Ventas</th><th>Publicación</th><th class="text-end">Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($titulos as $t): ?>
                <tr>
                    <td><?= e($t['id_titulo']) ?></td>
                    <td><?= e($t['titulo']) ?></td>
                    <td><?= e($t['tipo']) ?></td>
                    <td><?= e($t['nombre_pub'] ?? '—') ?></td>
                    <td class="text-end"><?= $t['precio'] !== null ? '$' . number_format((float) $t['precio'], 2) : '—' ?></td>
                    <td class="text-end"><?= $t['total_ventas'] !== null ? number_format((int) $t['total_ventas']) : '—' ?></td>
                    <td><?= e(substr((string) $t['fecha_pub'], 0, 10)) ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-warning" href="editar.php?id=<?= urlencode($t['id_titulo']) ?>"><i class="bi bi-pencil"></i> Editar</a>
                        <a class="btn btn-sm btn-danger" href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>"><i class="bi bi-trash"></i> Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$titulos): ?>
                <tr><td colspan="8" class="text-center py-4">No hay títulos registrados.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
