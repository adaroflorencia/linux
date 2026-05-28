<?php
require_once '../api/db.php';
require_once 'layout.php';

$db  = getDB();
$msg = '';
$err = '';

// --- Eliminar ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar') {
    $db->prepare("DELETE FROM historia_clinica WHERE id = ?")->execute([(int)$_POST['id']]);
    $msg = "Registro eliminado.";
}

// --- Agregar ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'agregar') {
    $paciente_id = (int) ($_POST['paciente_id'] ?? 0);
    $fecha       = trim($_POST['fecha']       ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $medico      = trim($_POST['medico']      ?? '');

    if ($paciente_id && $fecha && $descripcion) {
        $db->prepare("
            INSERT INTO historia_clinica (paciente_id, fecha, descripcion, medico)
            VALUES (?, ?, ?, ?)
        ")->execute([$paciente_id, $fecha, $descripcion, $medico]);
        $msg = "Registro guardado correctamente.";
    } else {
        $err = "Paciente, fecha y descripción son obligatorios.";
    }
}

// Filtro por paciente (opcional)
$filtro_paciente = (int) ($_GET['paciente_id'] ?? 0);

// --- Listar ---
$pacientes = $db->query("SELECT id, apellido, nombre FROM pacientes ORDER BY apellido")->fetchAll();

if ($filtro_paciente) {
    $stmt = $db->prepare("
        SELECT h.*, p.nombre, p.apellido
        FROM historia_clinica h
        JOIN pacientes p ON p.id = h.paciente_id
        WHERE h.paciente_id = ?
        ORDER BY h.fecha DESC
    ");
    $stmt->execute([$filtro_paciente]);
} else {
    $stmt = $db->query("
        SELECT h.*, p.nombre, p.apellido
        FROM historia_clinica h
        JOIN pacientes p ON p.id = h.paciente_id
        ORDER BY h.fecha DESC
    ");
}
$registros = $stmt->fetchAll();

paginaInicio("Historia Clínica");
?>

<?php if ($msg): ?><div class="alert alert-ok"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-err"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="card">
  <h3>➕ Nuevo Registro</h3>
  <?php if (empty($pacientes)): ?>
    <p class="empty">Primero registrá un paciente en <a href="pacientes.php">Pacientes</a>.</p>
  <?php else: ?>
  <form method="POST">
    <input type="hidden" name="accion" value="agregar">
    <div class="form-row">
      <div class="form-group">
        <label>Paciente *</label>
        <select name="paciente_id" required>
          <option value="">— Seleccioná —</option>
          <?php foreach ($pacientes as $p): ?>
            <option value="<?= $p['id'] ?>">
              <?= htmlspecialchars($p['apellido'] . ', ' . $p['nombre']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Fecha *</label>
        <input type="date" name="fecha" value="<?= date('Y-m-d') ?>" required>
      </div>
    </div>
    <div class="form-group">
      <label>Médico tratante</label>
      <input type="text" name="medico" placeholder="ej: Dr. García">
    </div>
    <div class="form-group">
      <label>Descripción / Nota clínica *</label>
      <textarea name="descripcion" required placeholder="Escribí la evolución, diagnóstico o indicaciones..."></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Guardar registro</button>
  </form>
  <?php endif; ?>
</div>

<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem">
  <h3 style="color:#0f4c81;margin:0">Registros (<?= count($registros) ?>)</h3>
  <?php if (!empty($pacientes)): ?>
  <form method="GET" style="display:flex;gap:8px;align-items:center">
    <select name="paciente_id" onchange="this.form.submit()"
            style="padding:6px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:0.85rem">
      <option value="0">— Todos los pacientes —</option>
      <?php foreach ($pacientes as $p): ?>
        <option value="<?= $p['id'] ?>" <?= $filtro_paciente===$p['id']?'selected':'' ?>>
          <?= htmlspecialchars($p['apellido'] . ', ' . $p['nombre']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </form>
  <?php endif; ?>
</div>

<!-- Tabla -->
<?php if (empty($registros)): ?>
  <p class="empty">No hay registros aún.</p>
<?php else: ?>
  <table>
    <thead>
      <tr>
        <th>Paciente</th>
        <th>Fecha</th>
        <th>Médico</th>
        <th>Descripción</th>
        <th>Acción</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($registros as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['apellido'] . ', ' . $r['nombre']) ?></td>
        <td><?= htmlspecialchars($r['fecha']) ?></td>
        <td><?= htmlspecialchars($r['medico'] ?? '—') ?></td>
        <td style="max-width:300px;white-space:pre-wrap"><?= htmlspecialchars($r['descripcion']) ?></td>
        <td>
          <form class="inline" method="POST"
                onsubmit="return confirm('¿Eliminar este registro?')">
            <input type="hidden" name="accion" value="eliminar">
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php paginaFin(); ?>
