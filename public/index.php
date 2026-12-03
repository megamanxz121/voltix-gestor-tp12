<?php
// Gestor de Pedidos y Tareas - Voltix Tech (TP N° 12)
$appName = getenv('APP_NAME') ?: 'Voltix Gestor';
$appEnv  = getenv('APP_ENV') ?: 'local';

$itemsFile = __DIR__ . '/../storage_items.json';
if (!file_exists($itemsFile)) {
    file_put_contents($itemsFile, json_encode([
        ['id' => 1, 'titulo' => 'Configurar repositorio GitHub', 'estado' => 'Completado', 'fecha_entrega' => '2026-12-05'],
        ['id' => 2, 'titulo' => 'Desplegar servicio web en Render', 'estado' => 'En progreso', 'fecha_entrega' => '2026-12-08'],
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$items = json_decode(file_get_contents($itemsFile), true) ?: [];
$estados = ['Pendiente', 'En progreso', 'Completado'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? 'crear';

    if ($accion === 'crear') {
        $titulo = trim($_POST['titulo'] ?? '');
        $fechaEntrega = trim($_POST['fecha_entrega'] ?? '');
        if ($titulo !== '') {
            $maxId = 0;
            foreach ($items as $it) {
                if ((int)$it['id'] > $maxId) {
                    $maxId = (int)$it['id'];
                }
            }
            $items[] = [
                'id' => $maxId + 1,
                'titulo' => $titulo,
                'estado' => 'Pendiente',
                'fecha_entrega' => $fechaEntrega !== '' ? $fechaEntrega : 'Sin fecha'
            ];
            file_put_contents($itemsFile, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    } elseif ($accion === 'cambiar_estado') {
        $id = (int)($_POST['id'] ?? 0);
        foreach ($items as &$it) {
            if ((int)$it['id'] === $id) {
                $idx = array_search($it['estado'], $estados, true);
                $siguiente = ($idx === false) ? 0 : ($idx + 1) % count($estados);
                $it['estado'] = $estados[$siguiente];
                break;
            }
        }
        unset($it);
        file_put_contents($itemsFile, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($appName) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
      <span class="navbar-brand mb-0 h1"><?= htmlspecialchars($appName) ?></span>
      <span class="badge bg-secondary">Entorno: <?= htmlspecialchars($appEnv) ?></span>
    </div>
  </nav>

  <div class="container">
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h5 class="card-title">Nueva tarea o pedido</h5>
        <form method="POST" class="row g-2">
          <input type="hidden" name="accion" value="crear">
          <div class="col-sm-6">
            <input type="text" name="titulo" class="form-control" placeholder="Ej.: Revisar entrega TP 12" required>
          </div>
          <div class="col-sm-3">
            <input type="date" name="fecha_entrega" class="form-control" title="Fecha de entrega">
          </div>
          <div class="col-sm-3 d-grid">
            <button type="submit" class="btn btn-primary">Agregar</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Listado actual</h5>
        <ul class="list-group list-group-flush">
          <?php foreach ($items as $item): ?>
            <?php
              $badgeClass = match ($item['estado']) {
                'Completado' => 'bg-success',
                'En progreso' => 'bg-warning text-dark',
                default => 'bg-info text-dark',
              };
              $fechaTexto = $item['fecha_entrega'] ?? 'Sin fecha';
            ?>
            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
              <div class="d-flex align-items-center flex-wrap gap-2">
                <span>#<?= (int)$item['id'] ?> — <?= htmlspecialchars($item['titulo']) ?></span>
                <span class="badge bg-light text-dark border">Entrega: <?= htmlspecialchars($fechaTexto) ?></span>
              </div>
              <div class="d-flex align-items-center gap-2">
                <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($item['estado']) ?></span>
                <form method="POST" class="m-0">
                  <input type="hidden" name="accion" value="cambiar_estado">
                  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-secondary">Cambiar estado</button>
                </form>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</body>
</html>