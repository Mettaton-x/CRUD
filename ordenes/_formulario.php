<?php
/**
 * ordenes/_formulario.php
 * Formulario compartido por nueva.php (alta) y editar.php (modificación).
 *
 * Variables que recibe:
 *   $datos        valores actuales de los campos
 *   $errores      errores de validación [campo => mensaje]
 *   $accion       URL a la que se envía el formulario
 *   $texto_boton  texto del botón de guardar
 *   $vehiculos    (solo alta) lista de vehículos para elegir
 */
$es_alta = isset($vehiculos);

$tipos = array_combine(TIPOS_SERVICIO, TIPOS_SERVICIO);
if ($datos['tipo_servicio'] !== '' && !isset($tipos[$datos['tipo_servicio']])) {
    $tipos[$datos['tipo_servicio']] = $datos['tipo_servicio'];   // conserva un valor ya guardado que no esté en la lista
}

mostrar_errores_formulario($errores);
?>
      <form class="formulario" action="<?= e($accion) ?>" method="post">
        <?= csrf_campo() ?>

        <?php if ($es_alta): ?>
          <div class="campo campo--completo">
            <label for="id_vehiculo">Vehículo *</label>
            <select id="id_vehiculo" name="id_vehiculo" required>
              <option value="">Seleccionar...</option>
              <?php foreach ($vehiculos as $v): ?>
                <option value="<?= e($v['id_vehiculo']) ?>"<?= (string) $v['id_vehiculo'] === $datos['id_vehiculo'] ? ' selected' : '' ?>>
                  <?= e($v['modelo'] . ' ' . $v['anio_modelo'] . ' · ' . $v['matricula'] . ' — ' . $v['cliente']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?= campo_error($errores, 'id_vehiculo') ?>
            <p class="ayuda">
              ¿No aparece? Primero registra al
              <a href="<?= e(url('clientes/nuevo.php')) ?>">cliente</a> y su
              <a href="<?= e(url('vehiculos/nuevo.php')) ?>">vehículo</a>.
            </p>
          </div>
        <?php endif; ?>

        <div class="campo">
          <label for="tipo_servicio">Tipo de servicio *</label>
          <select id="tipo_servicio" name="tipo_servicio" required>
            <option value="">Seleccionar...</option>
            <?= opciones_select($tipos, $datos['tipo_servicio']) ?>
          </select>
          <?= campo_error($errores, 'tipo_servicio') ?>
        </div>

        <div class="campo">
          <label for="estado">Estado *</label>
          <select id="estado" name="estado" required>
            <?= opciones_select(ESTADOS, $datos['estado']) ?>
          </select>
          <?= campo_error($errores, 'estado') ?>
        </div>

        <div class="campo">
          <label for="costo_total">Costo total *</label>
          <input type="number" id="costo_total" name="costo_total" min="0" max="99999999.99" step="0.01"
                 value="<?= e($datos['costo_total']) ?>" placeholder="0.00" required>
          <?= campo_error($errores, 'costo_total') ?>
        </div>

        <div class="campo">
          <label for="fecha">Fecha de ingreso *</label>
          <input type="date" id="fecha" name="fecha" value="<?= e($datos['fecha']) ?>" required>
          <?= campo_error($errores, 'fecha') ?>
        </div>

        <div class="campo campo--completo acciones">
          <button class="boton boton--principal" type="submit"><?= e($texto_boton) ?></button>
          <a class="boton" href="<?= e(url('ordenes/index.php')) ?>">Cancelar</a>
        </div>
      </form>
