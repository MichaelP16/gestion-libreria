<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db          = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tiendas     = $tiendaModel->getAll();

$pageTitle = 'Tiendas';
$active    = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        Listado de tiendas (<?= count($tiendas) ?>)
        <a class="btn btn-sm btn-bm" href="crear.php"><i class="bi bi-plus-circle"></i> Nueva tienda</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr><th>ID</th><th>Nombre</th><th>Dirección</th><th>Ciudad</th><th>Estado</th><th>País</th><th>C.P.</th><th>Términos</th><th class="text-end">Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($tiendas as $t): ?>
                <tr>
                    <td><?= e($t['id_tienda']) ?></td>
                    <td><?= e($t['nombre_tienda']) ?></td>
                    <td><?= e($t['direcc_tienda']) ?></td>
                    <td><?= e($t['ciudad']) ?></td>
                    <td><?= e($t['estado']) ?></td>
                    <td><?= e($t['pais']) ?></td>
                    <td><?= e($t['cod_postal']) ?></td>
                    <td><?= e($t['terminos']) ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-warning" href="editar.php?id=<?= urlencode($t['id_tienda']) ?>"><i class="bi bi-pencil"></i> Editar</a>
                        <a class="btn btn-sm btn-danger" href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>"><i class="bi bi-trash"></i> Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$tiendas): ?>
                <tr><td colspan="9" class="text-center py-4">No hay tiendas registradas.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
