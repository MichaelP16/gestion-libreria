<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db          = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id    = (string) ($_GET['id'] ?? '');
$tienda = $tiendaModel->getById($id);
if ($tienda === null) {
    flash('danger', 'La tienda solicitada no existe.');
    redirect('/views/tiendas/index.php');
}

$valores = $tienda;   // formulario precargado
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $valores = $_POST + ['id_tienda' => $id];
    $valores['id_tienda'] = $id;
    $tiendaModel->fill($valores);
    $errores = $tiendaModel->validar(false);

    if (!$errores) {
        $tiendaModel->update($id, $_POST);
        flash('success', 'Tienda actualizada correctamente.');
        redirect('/views/tiendas/index.php');
    }
}

$pageTitle  = 'Editar tienda';
$active     = 'tiendas';
$esNuevo    = false;
$textoBoton = 'Actualizar tienda';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card"><div class="card-body">
    <?php require __DIR__ . '/_form.php'; ?>
</div></div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
