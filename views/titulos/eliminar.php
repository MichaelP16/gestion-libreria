<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db          = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id     = (string) ($_GET['id'] ?? '');
$titulo = $tituloModel->getById($id);
if ($titulo === null) {
    flash('danger', 'El título solicitado no existe.');
    redirect('/views/titulos/index.php');
}

// La eliminación solo se ejecuta por POST tras la confirmación.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        $tituloModel->delete($id);
        flash('success', 'Título eliminado correctamente.');
    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('danger', 'No se pudo eliminar: el título tiene registros relacionados.');
    }
    redirect('/views/titulos/index.php');
}

$pageTitle = 'Eliminar título';
$active    = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card border-danger"><div class="card-body">
    <h2 class="h5">¿Eliminar este título?</h2>
    <p>Esta acción no se puede deshacer.</p>
    <ul>
        <li><strong>ID:</strong> <?= e($titulo['id_titulo']) ?></li>
        <li><strong>Título:</strong> <?= e($titulo['titulo']) ?></li>
        <li><strong>Editorial:</strong> <?= e($titulo['nombre_pub'] ?? '—') ?></li>
    </ul>
    <form method="post" class="d-flex gap-2">
        <?= csrf_field() ?>
        <button class="btn btn-danger" type="submit"><i class="bi bi-trash"></i> Sí, eliminar</button>
        <a class="btn btn-outline-secondary" href="index.php">Cancelar</a>
    </form>
</div></div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
