<?php
/**
 * clientes/_formulario.php
 * Formulario compartido por nuevo.php y editar.php.
 * Variables: $datos, $errores, $accion, $texto_boton
 */
mostrar_errores_formulario($errores);
?>
      <form class="formulario" action="<?= e($accion) ?>" method="post">
        <?= csrf_campo() ?>

        <div class="campo">
          <label for="nombre">Nombre completo *</label>
          <input type="text" id="nombre" name="nombre" maxlength="60" required
                 value="<?= e($datos['nombre']) ?>" placeholder="Ej. Carlos Ramírez">
          <?= campo_error($errores, 'nombre') ?>
        </div>

        <div class="campo">
          <label for="contacto">Teléfono o correo *</label>
          <input type="text" id="contacto" name="contacto" maxlength="100" required
                 value="<?= e($datos['contacto']) ?>" placeholder="477 123 4567">
          <?= campo_error($errores, 'contacto') ?>
        </div>

        <div class="campo">
          <label for="metodo_pago">Método de pago *</label>
          <select id="metodo_pago" name="metodo_pago" required>
            <option value="">Seleccionar...</option>
            <?= opciones_select(array_combine(METODOS_PAGO, METODOS_PAGO), $datos['metodo_pago']) ?>
          </select>
          <?= campo_error($errores, 'metodo_pago') ?>
        </div>

        <div class="campo campo--completo acciones">
          <button class="boton boton--principal" type="submit"><?= e($texto_boton) ?></button>
          <a class="boton" href="<?= e(url('clientes/index.php')) ?>">Cancelar</a>
        </div>
      </form>
