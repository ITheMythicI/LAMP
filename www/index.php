<?php

//Datos de conexion a la base de datos
$host = "db";
$dbname = getenv("MYSQL_DATABASE");
$user = getenv("MYSQL_USER");
$password = getenv("MYSQL_PASSWORD");

//Intentar conexion a la base de datos
$conn = new mysqli($host, $user, $password, $dbname);

if($conn->connect_error) {
    die("<p style= 'color: red;'>Error de conexión a la base de datos: " . $conn->connect_error . "</p>");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stack LAMP con Docker</title>
    <style>
        body{font-family: Arial, Helvetica, sans-serif; max-width: 600px; margin: 40px auto; padding: 20px;}
        .ok {color: green; font-weight: bold;}
        .info {background: white; padding: 10px; border-radius: 6px;}
    </style>
</head>
<body>
    <h1> Stack LAMP en Docker </h1>
    <p class="ok"> Conexion a MySQL exitosa </p>

    <div class="info">
        <strong> Servidor MySQL </strong> <?= $conn->host_info ?><br>
        <strong> Base de datos </strong> <?= $dbname ?> <br>
        <Strong> Version PHP: </Strong> <?= $conn->server_info ?>
    </div>

    <?php
    //Crear tabla de prueba si no existe
    $conn->query("CREATE TABLE IF NOT EXISTS mensajes
    (
        id INT AUTO_INCREMENT PRIMARY KEY,
        texto VARCHAR(255) NOT NULL,
        fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
    );

    //Insertar un registro de prueba
    $conn->query("INSERT INTO mensajes (texto) VALUES ('Hola desde PHP + Docker!')");

    //Leer registros
    $result = $conn->query("SELECT * FROM mensajes ORDER BY fecha DESC LIMIT 5");

    ?>

    <h2> Ultimos mensajes en la BD: </h2>
    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;";
    <tr style="background:#ddd;">
        <th>ID</th><th>Texto</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?=  $row['id'] ?></td>
            <td><?= htmlspecialchars($row['texto']) ?></td>
            <td><?= $row['fecha'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php $conn->close(); ?>

</body>
</html>