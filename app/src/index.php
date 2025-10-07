
<?php
header('Content-Type: text/html; charset=UTF-8');
$host = getenv('DB_HOST') ?: 'db';
$db   = getenv('DB_NAME') ?: 'clinicadb';
$user = getenv('DB_USER') ?: 'appuser';
$pass = getenv('DB_PASSWORD') ?: 'apppass';
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec("SET NAMES utf8mb4");
    $stmt = $pdo->query("SELECT id, nombre, apellido, email FROM pacientes ORDER BY id");
    $rows = $stmt->fetchAll();
} catch (Throwable $e) {
    http_response_code(500);
    echo "<h1>Error de conexión</h1>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Home - Clínica Demo</title>
</head>
<body>
  <h1>Clínica Demo</h1>
  <h2>Pacientes</h2>
  <?php if (!$rows): ?>
    <p>No hay registros en la tabla <code>pacientes</code>.</p>
  <?php else: ?>
    <table border="1">
      <thead>
        <tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Email</th></tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?php echo (int)$r['id']; ?></td>
            <td><?php echo htmlspecialchars($r['nombre']); ?></td>
            <td><?php echo htmlspecialchars($r['apellido']); ?></td>
            <td><?php echo htmlspecialchars($r['email']); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>
