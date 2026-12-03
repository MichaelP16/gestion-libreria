<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db          = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$valores = [];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $valores = $_POST;
    $tiendaModel->fill($_POST);
    $errores = $tiendaModel->validar(true);

    if (!$errores) {
        $tiendaModel->create($_POST);
        flash('success', 'Tienda creada correctamente.');
        redirect('/views/tiendas/index.php');
    }
}

$pageTitle  = 'Nueva tienda';
$active     = 'tiendas';
$esNuevo    = true;
$textoBoton = 'Guardar tienda';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card"><div class="card-body">
    <?php require __DIR__ . '/_form.php'; ?>
</div></div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
