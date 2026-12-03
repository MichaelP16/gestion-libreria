<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';
require_once __DIR__ . '/models/Publicador.php';

$db           = (new Database())->getConnection();
$tiendaModel  = new Tienda($db);
$tituloModel  = new Titulo($db);
$pubModel     = new Publicador($db);

$totalTiendas = $tiendaModel->count();
$totalTitulos = $tituloModel->count();
$totalPubs    = $pubModel->count();
$promedio     = $tituloModel->precioPromedio();
$recientes    = $tituloModel->getRecientes(5);

$pageTitle = 'Inicio';
$active    = 'inicio';
require __DIR__ . '/includes/header.php';

$stats = [
    ['Tiendas',      $totalTiendas, 'bi-shop',        '#fff3c4', '#b58900'],
    ['Títulos',      $totalTitulos, 'bi-book',        '#d7f5e8', '#00a05d'],
    ['Editoriales',  $totalPubs,    'bi-building',    '#fde0d8', '#f65129'],
    ['Precio promedio', '$' . number_format($promedio, 2), 'bi-cash-coin', '#e4e4ea', '#36363e'],
];
?>
<div class="row g-3 mb-4">
    <?php foreach ($stats as [$label, $value, $icon, $bg, $fg]): ?>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:<?= $bg ?>;color:<?= $fg ?>"><i class="bi <?= $icon ?>"></i></div>
                    <div>
                        <div class="stat-value"><?= e($value) ?></div>
                        <div><?= e($label) ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                Últimos títulos
                <a class="btn btn-sm btn-bm" href="<?= BASE_URL ?>/views/titulos/index.php">Ver todos</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>ID</th><th>Título</th><th>Editorial</th><th class="text-end">Precio</th></tr></thead>
                    <tbody>
                    <?php foreach ($recientes as $t): ?>
                        <tr>
                            <td><?= e($t['id_titulo']) ?></td>
                            <td><?= e($t['titulo']) ?></td>
                            <td><?= e($t['nombre_pub'] ?? '—') ?></td>
                            <td class="text-end"><?= $t['precio'] !== null ? '$' . number_format((float) $t['precio'], 2) : '—' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$recientes): ?>
                        <tr><td colspan="4" class="text-center py-4">Aún no hay títulos registrados.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Accesos rápidos</div>
            <div class="card-body d-grid gap-2">
                <a class="btn btn-bm" href="<?= BASE_URL ?>/views/tiendas/crear.php"><i class="bi bi-plus-circle"></i> Nueva tienda</a>
                <a class="btn btn-bm" href="<?= BASE_URL ?>/views/titulos/crear.php"><i class="bi bi-plus-circle"></i> Nuevo título</a>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
