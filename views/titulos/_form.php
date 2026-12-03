<?php
/**
 * Formulario compartido por crear.php y editar.php.
 * Variables esperadas: $valores, $errores, $esNuevo, $textoBoton, $publicadores
 */
$campo = static function (string $name, string $label, array $opt = []) use ($valores, $errores): void {
    $type     = $opt['type'] ?? 'text';
    $req      = !empty($opt['req']);
    $readonly = !empty($opt['readonly']);
    $col      = $opt['col'] ?? 'col-md-6';
    $inv      = isset($errores[$name]) ? ' is-invalid' : '';
    $val      = (string) ($valores[$name] ?? '');
    if ($type === 'date') { $val = substr($val, 0, 10); }
    ?>
    <div class="<?= $col ?>">
        <label class="form-label" for="<?= $name ?>"><?= e($label) ?><?= $req ? ' *' : '' ?></label>
        <?php if ($type === 'textarea'): ?>
            <textarea class="form-control<?= $inv ?>" id="<?= $name ?>" name="<?= $name ?>" rows="3" maxlength="255"><?= e($val) ?></textarea>
        <?php else: ?>
            <input type="<?= $type ?>" class="form-control<?= $inv ?>" id="<?= $name ?>" name="<?= $name ?>"
                   value="<?= e($val) ?>" <?= isset($opt['max']) ? 'maxlength="' . (int) $opt['max'] . '"' : '' ?>
                   <?= $type === 'number' ? 'step="' . ($opt['step'] ?? '0.01') . '" min="0"' : '' ?>
                   <?= $req ? 'required' : '' ?> <?= $readonly ? 'readonly' : '' ?>>
        <?php endif; ?>
        <?php if ($inv): ?><div class="invalid-feedback"><?= e($errores[$name]) ?></div><?php endif; ?>
    </div>
    <?php
};
$pubInv  = isset($errores['id_pub']) ? ' is-invalid' : '';
$conInv  = isset($errores['contrato']) ? ' is-invalid' : '';
?>
<form method="post" class="row g-3" novalidate>
    <?= csrf_field() ?>
    <?php $campo('id_titulo', 'ID del título', ['max' => 6, 'req' => true, 'readonly' => !$esNuevo, 'col' => 'col-md-3']); ?>
    <?php $campo('titulo', 'Título', ['max' => 60, 'req' => true, 'col' => 'col-md-9']); ?>
    <?php $campo('tipo', 'Tipo / género', ['max' => 15, 'req' => true, 'col' => 'col-md-4']); ?>

    <div class="col-md-8">
        <label class="form-label" for="id_pub">Editorial *</label>
        <select class="form-select<?= $pubInv ?>" id="id_pub" name="id_pub" required>
            <option value="">— Selecciona una editorial —</option>
            <?php foreach ($publicadores as $p): ?>
                <option value="<?= e($p['id_pub']) ?>" <?= ($valores['id_pub'] ?? '') === $p['id_pub'] ? 'selected' : '' ?>>
                    <?= e($p['nombre_pub']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if ($pubInv): ?><div class="invalid-feedback"><?= e($errores['id_pub']) ?></div><?php endif; ?>
    </div>

    <?php $campo('precio', 'Precio ($)', ['type' => 'number', 'col' => 'col-md-3']); ?>
    <?php $campo('avance', 'Avance ($)', ['type' => 'number', 'col' => 'col-md-3']); ?>
    <?php $campo('total_ventas', 'Total de ventas', ['type' => 'number', 'step' => '1', 'col' => 'col-md-3']); ?>

    <div class="col-md-3">
        <label class="form-label" for="contrato">¿Tiene contrato? *</label>
        <select class="form-select<?= $conInv ?>" id="contrato" name="contrato" required>
            <option value="">— Selecciona —</option>
            <option value="1" <?= (string) ($valores['contrato'] ?? '') === '1' ? 'selected' : '' ?>>Sí</option>
            <option value="0" <?= (string) ($valores['contrato'] ?? '') === '0' ? 'selected' : '' ?>>No</option>
        </select>
        <?php if ($conInv): ?><div class="invalid-feedback"><?= e($errores['contrato']) ?></div><?php endif; ?>
    </div>

    <?php $campo('fecha_pub', 'Fecha de publicación', ['type' => 'date', 'req' => true, 'col' => 'col-md-4']); ?>
    <?php $campo('notas', 'Notas', ['type' => 'textarea', 'col' => 'col-12']); ?>

    <div class="col-12 d-flex gap-2">
        <button class="btn btn-bm" type="submit"><i class="bi bi-check-circle"></i> <?= e($textoBoton) ?></button>
        <a class="btn btn-outline-secondary" href="index.php">Cancelar</a>
    </div>
</form>
