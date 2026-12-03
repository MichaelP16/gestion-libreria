<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db          = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id     = (string) ($_GET['id'] ?? '');
$tienda = $tiendaModel->getById($id);
if ($tienda === null) {
    flash('danger', 'La tienda solicitada no existe.');
    redirect('/views/tiendas/index.php');
}

// La eliminación solo se ejecuta por POST tras la confirmación.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        $tiendaModel->delete($id);
        flash('success', 'Tienda eliminada correctamente.');
    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('danger', 'No se pudo eliminar: la tienda tiene registros relacionados.');
    }
    redirect('/views/tiendas/index.php');
}

$pageTitle = 'Eliminar tienda';
$active    = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card border-danger"><div class="card-body">
    <h2 class="h5">¿Eliminar esta tienda?</h2>
    <p>Esta acción no se puede deshacer.</p>
    <ul>
        <li><strong>ID:</strong> <?= e($tienda['id_tienda']) ?></li>
        <li><strong>Nombre:</strong> <?= e($tienda['nombre_tienda']) ?></li>
        <li><strong>Ciudad:</strong> <?= e($tienda['ciudad']) ?></li>
    </ul>
    <form method="post" class="d-flex gap-2">
        <?= csrf_field() ?>
        <button class="btn btn-danger" type="submit"><i class="bi bi-trash"></i> Sí, eliminar</button>
        <a class="btn btn-outline-secondary" href="index.php">Cancelar</a>
    </form>
</div></div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
