<?php
$host = getenv('DB_HOST');   // vale "mysql"
$db   = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');

try {
    $cn = new mysqli($host, $user, $pass, $db, 3306);
    $cn->set_charset('utf8mb4');
    $res = $cn->query('SELECT codigo, cliente, origen, destino, peso, costo, estado, fecha_envio FROM envios ORDER BY id');
    $envios = $res->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Error de conexión: ' . htmlspecialchars($e->getMessage()));
}

$total  = count($envios);
$estado = array_count_values(array_column($envios, 'estado'));
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Consulta de envíos</title></head>
<body>
  <h1>Logística Integral Perú</h1>
  <p>Total: <?= $total ?> | Entregados: <?= $estado['Entregado'] ?? 0 ?> | En tránsito: <?= $estado['En tránsito'] ?? 0 ?> | Pendientes: <?= $estado['Pendiente'] ?? 0 ?></p>
  <table border="1">
    <tr><th>Código</th><th>Cliente</th><th>Origen</th><th>Destino</th><th>Peso</th><th>Costo (S/)</th><th>Estado</th><th>Fecha</th></tr>
    <?php foreach ($envios as $fila): ?>
      <tr><?php foreach ($fila as $valor): ?><td><?= htmlspecialchars($valor) ?></td><?php endforeach; ?></tr>
    <?php endforeach; ?>
  </table>
  <a href="index.html">Volver</a>
</body>
</html>