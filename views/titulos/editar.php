<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/../../models/Publicador.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db           = (new Database())->getConnection();
$tituloModel  = new Titulo($db);
$pubModel     = new Publicador($db);
$publicadores = $pubModel->getAll();

$id     = (string) ($_GET['id'] ?? '');
$titulo = $tituloModel->getById($id);
if ($titulo === null) {
    flash('danger', 'El título solicitado no existe.');
    redirect('/views/titulos/index.php');
}

$valores = $titulo;   // formulario precargado
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $valores = $_POST;
    $valores['id_titulo'] = $id;
    $tituloModel->fill($valores);
    $errores = $tituloModel->validar(false, $pubModel);

    if (!$errores) {
        $tituloModel->update($id, $_POST);
        flash('success', 'Título actualizado correctamente.');
        redirect('/views/titulos/index.php');
    }
}

$pageTitle  = 'Editar título';
$active     = 'titulos';
$esNuevo    = false;
$textoBoton = 'Actualizar título';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card"><div class="card-body">
    <?php require __DIR__ . '/_form.php'; ?>
</div></div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
