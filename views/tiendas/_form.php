<?php
/**
 * Formulario compartido por crear.php y editar.php.
 * Variables esperadas: $valores (array), $errores (array), $esNuevo (bool), $textoBoton (string)
 */
$campo = static function (string $name, string $label, int $max, string $col = 'col-md-6', bool $readonly = false) use ($valores, $errores): void {
    $inv = isset($errores[$name]) ? ' is-invalid' : '';
    ?>
    <div class="<?= $col ?>">
        <label class="form-label" for="<?= $name ?>"><?= e($label) ?> *</label>
        <input type="text" class="form-control<?= $inv ?>" id="<?= $name ?>" name="<?= $name ?>"
               maxlength="<?= $max ?>" value="<?= e($valores[$name] ?? '') ?>" required <?= $readonly ? 'readonly' : '' ?>>
        <?php if ($inv): ?><div class="invalid-feedback"><?= e($errores[$name]) ?></div><?php endif; ?>
    </div>
    <?php
};
$terminosInv = isset($errores['terminos']) ? ' is-invalid' : '';
?>
<form method="post" class="row g-3" novalidate>
    <?= csrf_field() ?>
    <?php $campo('id_tienda', 'ID de la tienda', 4, 'col-md-3', !$esNuevo); ?>
    <?php $campo('nombre_tienda', 'Nombre de la tienda', 40, 'col-md-9'); ?>
    <?php $campo('direcc_tienda', 'Dirección', 40, 'col-md-12'); ?>
    <?php $campo('ciudad', 'Ciudad', 15, 'col-md-4'); ?>
    <?php $campo('estado', 'Estado (2 letras)', 2, 'col-md-2'); ?>
    <?php $campo('pais', 'País (3 letras)', 3, 'col-md-2'); ?>
    <?php $campo('cod_postal', 'Código postal', 5, 'col-md-4'); ?>

    <div class="col-md-4">
        <label class="form-label" for="terminos">Términos de pago *</label>
        <select class="form-select<?= $terminosInv ?>" id="terminos" name="terminos" required>
            <option value="">— Selecciona —</option>
            <?php foreach (Tienda::TERMINOS as $t): ?>
                <option value="<?= e($t) ?>" <?= ($valores['terminos'] ?? '') === $t ? 'selected' : '' ?>><?= e($t) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if ($terminosInv): ?><div class="invalid-feedback"><?= e($errores['terminos']) ?></div><?php endif; ?>
    </div>

    <div class="col-12 d-flex gap-2">
        <button class="btn btn-bm" type="submit"><i class="bi bi-check-circle"></i> <?= e($textoBoton) ?></button>
        <a class="btn btn-outline-secondary" href="index.php">Cancelar</a>
    </div>
</form>
