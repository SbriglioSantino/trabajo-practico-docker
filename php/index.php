<?php
$host     = 'db';
$usuario  = 'appuser';
$password = 'apppassword';
$base     = 'practica_db';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$base;charset=utf8",
        $usuario,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    echo "<!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <title>Trabajo Práctico Docker</title>
        <style>
            body  { font-family: Arial, sans-serif; margin: 40px; background: #f0f4f8; }
            h1    { color: #2c3e50; }
            table { border-collapse: collapse; width: 60%; background: white; }
            th    { background: #2980b9; color: white; padding: 10px 16px; }
            td    { padding: 10px 16px; border-bottom: 1px solid #ddd; }
        </style>
    </head>
    <body>
        <h1>Trabajo Práctico — Docker</h1>
        <p style='color:green'><b>Conexión exitosa a MariaDB</b></p>
        <h2>Listado de alumnos</h2>";

    $stmt    = $pdo->query("SELECT * FROM alumnos ORDER BY id");
    $alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<table>
        <tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Carrera</th></tr>";

    foreach ($alumnos as $a) {
        echo "<tr>
            <td>" . htmlspecialchars($a['id'])       . "</td>
            <td>" . htmlspecialchars($a['nombre'])    . "</td>
            <td>" . htmlspecialchars($a['apellido'])  . "</td>
            <td>" . htmlspecialchars($a['carrera'])   . "</td>
        </tr>";
    }

    echo "</table></body></html>";

} catch (PDOException $e) {
    echo "<h2 style='color:red'>Error: " . $e->getMessage() . "</h2>";
}
?>
