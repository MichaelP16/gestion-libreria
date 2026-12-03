<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/../../models/Publicador.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db          = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$pubModel    = new Publicador($db);
$publicadores = $pubModel->getAll();   // alimenta el <select>

$valores = [];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $valores = $_POST;
    $tituloModel->fill($_POST);
    $errores = $tituloModel->validar(true, $pubModel);

    if (!$errores) {
        $tituloModel->create($_POST);
        flash('success', 'Título creado correctamente.');
        redirect('/views/titulos/index.php');
    }
}

$pageTitle  = 'Nuevo título';
$active     = 'titulos';
$esNuevo    = true;
$textoBoton = 'Guardar título';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card"><div class="card-body">
    <?php require __DIR__ . '/_form.php'; ?>
</div></div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
