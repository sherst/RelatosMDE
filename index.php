<?php
/**
 * ============================================================================
 *  index.php  ·  PÁGINA PRINCIPAL DEL CATÁLOGO
 * ============================================================================
 *  Orden de lo que pasa aquí:
 *    1. Se carga la configuración (config.php) y los datos (datos/relatos.json).
 *    2. Se leen los filtros de la URL (?q=…&anio=…) y se filtran/ordenan los relatos.
 *    3. Se imprime el HTML: cabecera, filtros, lista de relatos, pie.
 *
 *  La búsqueda funciona con un formulario normal (método GET), así que no
 *  necesita JavaScript y cualquier búsqueda se puede copiar como enlace.
 *
 *  Dónde tocar cada cosa:
 *    Textos y opciones ........ config.php
 *    Colores y tipografías .... css/estilo.css
 *    Aspecto de una tarjeta ... includes/vistas.php
 *    Filtros y orden .......... includes/datos.php
 */
require __DIR__ . '/includes/datos.php';
require __DIR__ . '/includes/vistas.php';

$cfg = cargar_config();
date_default_timezone_set($cfg['zona_horaria'] ?? 'UTC');
$datos = cargar_datos($cfg['archivo_datos']);
$todos = $datos['relatos'];

// ---- 2. Filtros y orden ----
$f = leer_filtros($_GET);
$visibles = ordenar(filtrar($todos, $f), $f['orden']);
$agrupar = ($f['orden'] === 'reciente');               // solo "reciente" se muestra por secciones
$dinamicas = lista_dinamicas($todos);
$porDinamica = [];
foreach ($dinamicas as $d) { $porDinamica[$d['orden']] = $d; }
$premios = lista_premios($todos);
$conResenas = !empty($cfg['mostrar_resenas']) && hay_resenas($todos);

// ---- Cifras de la cabecera (sobre TODOS los relatos, no sobre los filtrados) ----
$cifras = ['Relatos' => count($todos), 'Dinámicas' => count($dinamicas),
           'Ganadores' => count(array_filter($todos, fn($r) => !empty($r['ganador'])))];
if ($conResenas) {
    $cifras['Reseñas'] = array_sum(array_map(fn($r) => (int) ($r['resenas'] ?? 0), $todos));
}
$hayFiltro = $f['q'] !== '' || $f['anio'] || $f['dinamica'] || $f['premio'] !== '' || $f['ganadores'];
$anios = array_values(array_unique(array_map(fn($r) => (int) $r['anio'], $todos)));
rsort($anios);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($cfg['nombre']) ?> · Relatos</title>
  <meta name="description" content="<?= e($cfg['subtitulo']) ?>">
  <!-- Tipografías de máquina de escribir (Google Fonts). Si no cargan, se usa Courier New. -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:ital,wght@0,400;0,700;1,400&family=Special+Elite&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<!-- ======================= CABECERA ======================= -->
<header class="portada-sitio">
  <div class="marca">
    <?= html_logo($cfg) ?>
    <div>
      <h1><?= e($cfg['nombre']) ?><span class="cursor" aria-hidden="true"></span></h1>
      <p class="subtitulo"><?= e($cfg['subtitulo']) ?></p>
    </div>
  </div>
  <p class="lema"><?= e($cfg['lema']) ?></p>
  <?php if ($cfg['url_invitacion']): ?>
    <p><a class="tecla" href="<?= e($cfg['url_invitacion']) ?>" target="_blank" rel="noopener">Únete a la comunidad</a></p>
  <?php endif; ?>

  <dl class="cifras">
    <?php foreach ($cifras as $rotulo => $valor): ?>
      <div><dt><?= e($rotulo) ?></dt><dd><?= e($valor) ?></dd></div>
    <?php endforeach; ?>
  </dl>
</header>

<?php if ($datos['error']): ?>
  <main><p class="aviso"><?= e($datos['error']) ?></p></main>
<?php else: ?>

<!-- ======================= FILTROS ======================= -->
<form class="filtros" method="get" action="./" role="search">
  <label class="campo buscar">Buscar
    <input type="search" name="q" value="<?= e($f['q']) ?>" placeholder="título, autor, seudónimo o sinopsis">
  </label>
  <label class="campo">Año
    <select name="anio">
      <?= html_opcion('', 'Todos', $f['anio']) ?>
      <?php foreach ($anios as $a) echo html_opcion($a, (string) $a, $f['anio']); ?>
    </select>
  </label>
  <label class="campo">Dinámica
    <select name="dinamica">
      <?= html_opcion('', 'Todas', $f['dinamica']) ?>
      <?php foreach ($dinamicas as $d):
        if ($f['anio'] && $d['anio'] !== $f['anio']) continue;
        echo html_opcion($d['orden'], $d['nombre'] . ' (' . trim($d['mes'] . ' ' . $d['anio']) . ')', $f['dinamica']);
      endforeach; ?>
    </select>
  </label>
  <?php if ($premios && !empty($cfg['mostrar_premios'])): ?>
  <label class="campo">Premio
    <select name="premio">
      <?= html_opcion('', 'Todos', $f['premio']) ?>
      <?php foreach ($premios as $cat => $n) echo html_opcion($cat, "$cat ($n)", $f['premio']); ?>
    </select>
  </label>
  <?php endif; ?>
  <label class="campo">Ordenar por
    <select name="orden">
      <?= html_opcion('reciente', 'Más recientes', $f['orden']) ?>
      <?php if ($conResenas) echo html_opcion('resenas', 'Más reseñas', $f['orden']); ?>
      <?= html_opcion('az', 'Título (A–Z)', $f['orden']) ?>
    </select>
  </label>
  <label class="campo marca-check">
    <input type="checkbox" name="ganadores" value="1" <?= $f['ganadores'] ? 'checked' : '' ?>> Solo ganadores
  </label>
  <div class="acciones">
    <button type="submit" class="tecla">Buscar</button>
    <?php if ($hayFiltro || $f['orden'] !== 'reciente'): ?><a class="limpiar" href="./">Limpiar</a><?php endif; ?>
  </div>
</form>

<!-- ======================= LISTA ======================= -->
<main>
  <p class="conteo" aria-live="polite"><?= e(plural_es(count($visibles), 'relato', 'relatos')) ?><?= $hayFiltro ? ' con estos filtros' : '' ?></p>

  <?php if (!$visibles): ?>
    <p class="aviso">No encontré relatos con esos filtros. <a href="./">Ver todos</a></p>

  <?php elseif ($agrupar): ?>
    <?php foreach (agrupar_por_dinamica($visibles) as $orden => $lista): ?>
      <section class="dinamica">
        <?= html_encabezado_dinamica($porDinamica[$orden], $lista) ?>
        <div class="rejilla">
          <?php foreach ($lista as $r) echo html_tarjeta($r, $cfg); ?>
        </div>
      </section>
    <?php endforeach; ?>

  <?php else: ?>
    <section class="dinamica">
      <div class="rejilla">
        <?php foreach ($visibles as $r) echo html_tarjeta($r, $cfg, true); ?>
      </div>
    </section>
  <?php endif; ?>
</main>
<?php endif; ?>

<!-- ======================= PIE ======================= -->
<footer class="pie-sitio">
  <p><?= e($cfg['pie']) ?></p>
  <?php if (!empty($datos['generado'])): ?><p>Actualizado el <?= e(fecha_larga($datos['generado'])) ?>.</p><?php endif; ?>
  <p class="firma">— <?= e($cfg['nombre']) ?> —</p>
</footer>

</body>
</html>
