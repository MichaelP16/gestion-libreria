<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';

$pageTitle = $pageTitle ?? 'BookManager';
$active    = $active ?? 'inicio';
$flash     = flash();

$menu = [
    'inicio'  => ['Inicio',  '/index.php',                 'bi-speedometer2'],
    'tiendas' => ['Tiendas', '/views/tiendas/index.php',   'bi-shop'],
    'titulos' => ['Títulos', '/views/titulos/index.php',   'bi-book'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · BookManager</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/bookmanager.css" rel="stylesheet">
</head>
<body>
<div class="bm-wrapper">

    <!-- ===== Sidebar ===== -->
    <aside class="bm-sidebar collapse d-lg-flex flex-column" id="sidebar">
        <a class="bm-brand" href="<?= BASE_URL ?>/index.php">
            <i class="bi bi-journal-bookmark-fill"></i> BookManager
        </a>
        <nav class="nav flex-column mt-3">
            <?php foreach ($menu as $key => [$label, $url, $icon]): ?>
                <a class="nav-link <?= $active === $key ? 'active' : '' ?>" href="<?= BASE_URL . $url ?>">
                    <i class="bi <?= $icon ?>"></i> <?= e($label) ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="bm-sidebar-foot mt-auto">Sistema de Gestión de Librería</div>
    </aside>

    <!-- ===== Contenido ===== -->
    <div class="bm-main">
        <header class="bm-topbar">
            <button class="btn btn-outline-secondary d-lg-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#sidebar" aria-label="Menú">
                <i class="bi bi-list"></i>
            </button>
            <h1 class="h4 mb-0"><?= e($pageTitle) ?></h1>
        </header>

        <main class="bm-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                    <?= e($flash['msg']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endif; ?>
