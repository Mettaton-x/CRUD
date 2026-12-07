<?php
/**
 * vehiculos/_formulario.php
 * Formulario compartido por nuevo.php y editar.php.
 * Variables: $datos, $errores, $accion, $texto_boton, $clientes
 */
mostrar_errores_formulario($errores);
?>
      <form class="formulario" action="<?= e($accion) ?>" method="post">
        <?= csrf_campo() ?>

        <div class="campo">
          <label for="modelo">Marca y modelo *</label>
          <input type="text" id="modelo" name="modelo" maxlength="50" required
                 value="<?= e($datos['modelo']) ?>" placeholder="Ej. Nissan Versa">
          <?= campo_error($errores, 'modelo') ?>
        </div>

        <div class="campo">
          <label for="anio_modelo">Año *</label>
          <input type="number" id="anio_modelo" name="anio_modelo" min="1950" max="<?= (int) date('Y') + 1 ?>" required
                 value="<?= e($datos['anio_modelo']) ?>" placeholder="2018">
          <?= campo_error($errores, 'anio_modelo') ?>
        </div>

        <div class="campo">
          <label for="matricula">Placas *</label>
          <input type="text" id="matricula" name="matricula" maxlength="15" required
                 value="<?= e($datos['matricula']) ?>" placeholder="ABC-123-D">
          <?= campo_error($errores, 'matricula') ?>
        </div>

        <div class="campo">
          <label for="id_cliente">Propietario *</label>
          <select id="id_cliente" name="id_cliente" required>
            <option value="">Seleccionar...</option>
            <?php foreach ($clientes as $c): ?>
              <option value="<?= e($c['id_cliente']) ?>"<?= (string) $c['id_cliente'] === (string) $datos['id_cliente'] ? ' selected' : '' ?>>
                <?= e($c['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?= campo_error($errores, 'id_cliente') ?>
          <p class="ayuda">¿No aparece? <a href="<?= e(url('clientes/nuevo.php')) ?>">Registra primero al cliente</a>.</p>
        </div>

        <div class="campo campo--completo acciones">
          <button class="boton boton--principal" type="submit"><?= e($texto_boton) ?></button>
          <a class="boton" href="<?= e(url('vehiculos/index.php')) ?>">Cancelar</a>
        </div>
      </form>
