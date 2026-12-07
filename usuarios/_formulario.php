<?php
/**
 * usuarios/_formulario.php
 * Formulario compartido por nuevo.php y editar.php.
 * Variables: $datos, $errores, $accion, $texto_boton, $es_edicion, $es_propio
 */
mostrar_errores_formulario($errores);
?>
      <form class="formulario" action="<?= e($accion) ?>" method="post" autocomplete="off">
        <?= csrf_campo() ?>

        <div class="campo">
          <label for="nombre">Nombre completo *</label>
          <input type="text" id="nombre" name="nombre" maxlength="60" required
                 value="<?= e($datos['nombre']) ?>">
          <?= campo_error($errores, 'nombre') ?>
          <p class="ayuda">Máximo 60 caracteres.</p>
        </div>

        <div class="campo">
          <label for="usuario">Usuario *</label>
          <input type="text" id="usuario" name="usuario" maxlength="25" required
                 value="<?= e($datos['usuario']) ?>">
          <?= campo_error($errores, 'usuario') ?>
          <p class="ayuda">De 4 a 25 caracteres: letras, números, punto o guion bajo.</p>
        </div>

        <div class="campo">
          <label for="tipo_usuario">Tipo de usuario *</label>
          <select id="tipo_usuario" name="tipo_usuario" required<?= $es_propio ? ' disabled' : '' ?>>
            <option value="">Seleccionar...</option>
            <?= opciones_select(TIPOS_USUARIO, $datos['tipo_usuario']) ?>
          </select>
          <?= campo_error($errores, 'tipo_usuario') ?>
          <?php if ($es_propio): ?>
            <p class="ayuda">No puedes cambiar tu propio tipo de usuario.</p>
          <?php endif; ?>
        </div>

        <div class="campo">
          <label for="estado">Estado *</label>
          <select id="estado" name="estado" required<?= $es_propio ? ' disabled' : '' ?>>
            <?= opciones_select(['1' => 'Activo', '0' => 'Inactivo'], (string) $datos['estado']) ?>
          </select>
          <?= campo_error($errores, 'estado') ?>
          <?php if ($es_propio): ?>
            <p class="ayuda">No puedes desactivar tu propia cuenta.</p>
          <?php endif; ?>
        </div>

        <div class="campo">
          <label for="password">Contraseña<?= $es_edicion ? '' : ' *' ?></label>
          <input type="password" id="password" name="password" maxlength="72" autocomplete="new-password"
                 <?= $es_edicion ? '' : 'required' ?>>
          <?= campo_error($errores, 'password') ?>
          <p class="ayuda">
            <?= $es_edicion ? 'Déjala en blanco para conservar la actual. ' : '' ?>Mínimo 8 caracteres. Se guarda cifrada (hash).
          </p>
        </div>

        <div class="campo">
          <label for="password2">Confirmar contraseña<?= $es_edicion ? '' : ' *' ?></label>
          <input type="password" id="password2" name="password2" maxlength="72" autocomplete="new-password"
                 <?= $es_edicion ? '' : 'required' ?>>
          <?= campo_error($errores, 'password2') ?>
        </div>

        <div class="campo campo--completo acciones">
          <button class="boton boton--principal" type="submit"><?= e($texto_boton) ?></button>
          <a class="boton" href="<?= e(url('usuarios/index.php')) ?>">Cancelar</a>
        </div>
      </form>
